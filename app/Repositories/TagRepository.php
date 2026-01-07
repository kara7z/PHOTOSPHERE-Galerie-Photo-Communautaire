<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
use Exception;

class TagRepository
{
    private PDO $pdo;
    private array $cache = [];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getPopularTags(int $limit = 50, ?string $period = null): array
    {
        $cacheKey = "popular_tags_{$limit}_{$period}";
        
        if (isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }

        $sql = "
            SELECT t.tag_name, COUNT(pt.post_id) as count
            FROM tag t
            LEFT JOIN post_tag pt ON t.tag_name = pt.tag_name
        ";

        if ($period) {
            $sql .= " LEFT JOIN post p ON pt.post_id = p.id";
            
            switch ($period) {
                case 'day':
                    $sql .= " WHERE p.publish_date >= DATE_SUB(NOW(), INTERVAL 1 DAY)";
                    break;
                case 'week':
                    $sql .= " WHERE p.publish_date >= DATE_SUB(NOW(), INTERVAL 1 WEEK)";
                    break;
                case 'month':
                    $sql .= " WHERE p.publish_date >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
                    break;
            }
        }

        $sql .= " GROUP BY t.tag_name ORDER BY count DESC, t.tag_name ASC LIMIT :limit";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->cache[$cacheKey] = $results;

        return $results;
    }

    public function searchTags(string $query, int $limit = 20): array
    {
        $stmt = $this->pdo->prepare("
            SELECT t.tag_name, COUNT(pt.post_id) as usage_count
            FROM tag t
            LEFT JOIN post_tag pt ON t.tag_name = pt.tag_name
            WHERE LOWER(t.tag_name) LIKE LOWER(:query)
            GROUP BY t.tag_name
            ORDER BY usage_count DESC, t.tag_name ASC
            LIMIT :limit
        ");

        $stmt->bindValue('query', $query . '%', PDO::PARAM_STR);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPhotosByTag(string $tagName, int $page = 1, int $perPage = 30): array
    {
        $offset = ($page - 1) * $perPage;

        $countStmt = $this->pdo->prepare("
            SELECT COUNT(*) 
            FROM post p
            INNER JOIN post_tag pt ON p.id = pt.post_id
            WHERE pt.tag_name = :tagName AND p.status = 'published'
        ");
        $countStmt->execute(['tagName' => $tagName]);
        $total = (int)$countStmt->fetchColumn();

        $stmt = $this->pdo->prepare("
            SELECT p.*, u.username, u.pic_url as user_pic
            FROM post p
            INNER JOIN post_tag pt ON p.id = pt.post_id
            INNER JOIN user u ON p.user_id = u.id
            WHERE pt.tag_name = :tagName AND p.status = 'published'
            ORDER BY p.publish_date DESC
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue('tagName', $tagName, PDO::PARAM_STR);
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'photos' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => (int)ceil($total / $perPage)
        ];
    }

    public function getTagStats(string $tagName): array
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as total_photos
            FROM post_tag
            WHERE tag_name = :tagName
        ");
        $stmt->execute(['tagName' => $tagName]);
        $totalPhotos = (int)$stmt->fetchColumn();

        $stmt = $this->pdo->prepare("
            SELECT 
                DATE_FORMAT(p.publish_date, '%Y-%m') as month,
                COUNT(*) as count
            FROM post p
            INNER JOIN post_tag pt ON p.id = pt.post_id
            WHERE pt.tag_name = :tagName
            GROUP BY month
            ORDER BY month DESC
            LIMIT 12
        ");
        $stmt->execute(['tagName' => $tagName]);
        $monthlyStats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->pdo->prepare("
            SELECT 
                u.id,
                u.username,
                u.pic_url,
                COUNT(*) as photo_count
            FROM user u
            INNER JOIN post p ON u.id = p.user_id
            INNER JOIN post_tag pt ON p.id = pt.post_id
            WHERE pt.tag_name = :tagName
            GROUP BY u.id, u.username, u.pic_url
            ORDER BY photo_count DESC
            LIMIT 10
        ");
        $stmt->execute(['tagName' => $tagName]);
        $topUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'tag_name' => $tagName,
            'total_photos' => $totalPhotos,
            'monthly_histogram' => $monthlyStats,
            'top_users' => $topUsers
        ];
    }

    public function mergeTags(string $fromTag, string $toTag): bool
    {
        $this->pdo->beginTransaction();
        
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) FROM tag WHERE tag_name = :tagName
            ");
            $stmt->execute(['tagName' => $toTag]);
            if ($stmt->fetchColumn() == 0) {
                $stmt = $this->pdo->prepare("
                    INSERT INTO tag (tag_name, usage_count) VALUES (:tagName, 0)
                ");
                $stmt->execute(['tagName' => $toTag]);
            }

            $stmt = $this->pdo->prepare("
                UPDATE post_tag SET tag_name = :toTag 
                WHERE tag_name = :fromTag 
                AND post_id NOT IN (
                    SELECT post_id FROM (
                        SELECT post_id FROM post_tag WHERE tag_name = :toTag
                    ) as existing
                )
            ");
            $stmt->execute(['fromTag' => $fromTag, 'toTag' => $toTag]);

            $stmt = $this->pdo->prepare("
                DELETE FROM post_tag WHERE tag_name = :fromTag
            ");
            $stmt->execute(['fromTag' => $fromTag]);

            $stmt = $this->pdo->prepare("
                UPDATE tag SET usage_count = (
                    SELECT COUNT(*) FROM post_tag WHERE tag_name = :tagName
                ) WHERE tag_name = :tagName
            ");
            $stmt->execute(['tagName' => $toTag]);

            $stmt = $this->pdo->prepare("DELETE FROM tag WHERE tag_name = :fromTag");
            $stmt->execute(['fromTag' => $fromTag]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function createTag(string $tagName): bool
    {
        $stmt = $this->pdo->prepare("
            INSERT IGNORE INTO tag (tag_name, usage_count) VALUES (:tagName, 0)
        ");
        return $stmt->execute(['tagName' => strtolower(trim($tagName))]);
    }

    public function deleteTag(string $tagName): bool
    {
        $this->pdo->beginTransaction();
        
        try {
            $stmt = $this->pdo->prepare("DELETE FROM post_tag WHERE tag_name = :tagName");
            $stmt->execute(['tagName' => $tagName]);

            $stmt = $this->pdo->prepare("DELETE FROM tag WHERE tag_name = :tagName");
            $stmt->execute(['tagName' => $tagName]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function updateUsageCount(string $tagName): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE tag SET usage_count = (
                SELECT COUNT(*) FROM post_tag WHERE tag_name = :tagName
            ) WHERE tag_name = :tagName
        ");
        $stmt->execute(['tagName' => $tagName]);
    }

    public function clearCache(): void
    {
        $this->cache = [];
    }
}