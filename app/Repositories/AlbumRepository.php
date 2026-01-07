<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Album;
use PDO;
use Exception;

class AlbumRepository implements RepositoryInterface
{
    private PDO $pdo;
    private UserRepository $userRepository;

    public function __construct(PDO $pdo, UserRepository $userRepository)
    {
        $this->pdo = $pdo;
        $this->userRepository = $userRepository;
    }

    public function createAlbum(int $userId, string $title, string $description, bool $isPrivate): int
    {
        $user = $this->userRepository->find($userId);
        if (!$user) {
            throw new Exception("User not found");
        }

        if ($isPrivate && $user->getRole() === 'basic') {
            throw new Exception("Only premium users can create private albums");
        }

        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM album WHERE user_id = :userId AND title = :title
        ");
        $stmt->execute(['userId' => $userId, 'title' => $title]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("Album with this title already exists");
        }

        $album = new Album($title, $description, $userId, $isPrivate);

        $stmt = $this->pdo->prepare("
            INSERT INTO album (title, description, user_id, is_private, status, publish_date, update_date)
            VALUES (:title, :description, :userId, :isPrivate, :status, NOW(), NOW())
        ");

        $stmt->execute([
            'title' => $album->getTitle(),
            'description' => $album->getDescription(),
            'userId' => $album->getUserId(),
            'isPrivate' => $album->isPrivate() ? 1 : 0,
            'status' => $album->getStatus()
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function addPhotoToAlbum(int $albumId, int $photoId, int $userId): bool
    {
        $album = $this->find($albumId);
        if (!$album || $album->getUserId() !== $userId) {
            throw new Exception("Album not found or access denied");
        }

        $stmt = $this->pdo->prepare("
            SELECT user_id FROM post WHERE id = :photoId
        ");
        $stmt->execute(['photoId' => $photoId]);
        $photoUserId = $stmt->fetchColumn();
        
        if ($photoUserId !== $userId) {
            throw new Exception("Photo not found or access denied");
        }

        if ($album->getPhotoCount() >= 100) {
            throw new Exception("Album is full (max 100 photos)");
        }

        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM album_photo WHERE album_id = :albumId AND photo_id = :photoId
        ");
        $stmt->execute(['albumId' => $albumId, 'photoId' => $photoId]);
        if ($stmt->fetchColumn() > 0) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO album_photo (album_id, photo_id) VALUES (:albumId, :photoId)
            ");
            $stmt->execute(['albumId' => $albumId, 'photoId' => $photoId]);

            $stmt = $this->pdo->prepare("
                UPDATE album SET pic_count = pic_count + 1, update_date = NOW() WHERE id = :albumId
            ");
            $stmt->execute(['albumId' => $albumId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function removePhotoFromAlbum(int $albumId, int $photoId, int $userId): bool
    {
        $album = $this->find($albumId);
        if (!$album || $album->getUserId() !== $userId) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("
                DELETE FROM album_photo WHERE album_id = :albumId AND photo_id = :photoId
            ");
            $stmt->execute(['albumId' => $albumId, 'photoId' => $photoId]);

            $stmt = $this->pdo->prepare("
                UPDATE album SET pic_count = GREATEST(0, pic_count - 1), update_date = NOW() WHERE id = :albumId
            ");
            $stmt->execute(['albumId' => $albumId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function getAlbumWithPhotos(int $albumId, int $userId, int $page = 1, int $perPage = 30): ?array
    {
        $album = $this->find($albumId);
        if (!$album) {
            return null;
        }

        if ($album->isPrivate() && $album->getUserId() !== $userId) {
            return null;
        }

        $offset = ($page - 1) * $perPage;

        $stmt = $this->pdo->prepare("
            SELECT p.*, u.username, u.pic_url as user_pic
            FROM post p
            INNER JOIN album_photo ap ON p.id = ap.photo_id
            INNER JOIN user u ON p.user_id = u.id
            WHERE ap.album_id = :albumId
            ORDER BY ap.id DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue('albumId', $albumId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'album' => [
                'id' => $album->getId(),
                'title' => $album->getTitle(),
                'description' => $album->getDescription(),
                'userId' => $album->getUserId(),
                'photoCount' => $album->getPhotoCount(),
                'isPrivate' => $album->isPrivate()
            ],
            'photos' => $photos,
            'page' => $page,
            'perPage' => $perPage,
            'total' => $album->getPhotoCount()
        ];
    }

    public function getUserAlbums(int $userId, bool $includePrivate = true, int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT a.*, 
                   (SELECT p.pic_url FROM post p 
                    INNER JOIN album_photo ap ON p.id = ap.photo_id 
                    WHERE ap.album_id = a.id ORDER BY ap.id DESC LIMIT 1) as cover_photo
            FROM album a
            WHERE a.user_id = :userId
        ";

        if (!$includePrivate) {
            $sql .= " AND a.is_private = 0";
        }

        $sql .= " ORDER BY a.update_date DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('userId', $userId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateAlbum(int $albumId, int $userId, array $data): bool
    {
        $album = $this->find($albumId);
        if (!$album || $album->getUserId() !== $userId) {
            return false;
        }

        $updates = [];
        $params = ['albumId' => $albumId];

        if (isset($data['title'])) {
            $updates[] = "title = :title";
            $params['title'] = $data['title'];
        }

        if (isset($data['description'])) {
            $updates[] = "description = :description";
            $params['description'] = $data['description'];
        }

        if (isset($data['isPrivate'])) {
            $user = $this->userRepository->find($userId);
            if ($data['isPrivate'] && $user->getRole() === 'basic') {
                throw new Exception("Only premium users can create private albums");
            }
            $updates[] = "is_private = :isPrivate";
            $params['isPrivate'] = $data['isPrivate'] ? 1 : 0;
        }

        if (empty($updates)) {
            return false;
        }

        $updates[] = "update_date = NOW()";
        $sql = "UPDATE album SET " . implode(', ', $updates) . " WHERE id = :albumId";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function deleteAlbum(int $albumId, int $userId): bool
    {
        $album = $this->find($albumId);
        if (!$album || $album->getUserId() !== $userId) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("DELETE FROM album_photo WHERE album_id = :albumId");
            $stmt->execute(['albumId' => $albumId]);

            $stmt = $this->pdo->prepare("DELETE FROM album WHERE id = :albumId");
            $stmt->execute(['albumId' => $albumId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function find(int $id): ?Album
    {
        $stmt = $this->pdo->prepare("SELECT * FROM album WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return $this->hydrate($data);
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM album ORDER BY update_date DESC");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($data) => $this->hydrate($data), $results);
    }

    public function findBy(array $criteria): array
    {
        $conditions = [];
        $params = [];

        foreach ($criteria as $field => $value) {
            $conditions[] = "$field = :$field";
            $params[$field] = $value;
        }

        $sql = "SELECT * FROM album WHERE " . implode(' AND ', $conditions);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($data) => $this->hydrate($data), $results);
    }

    public function findOneBy(array $criteria): ?Album
    {
        $results = $this->findBy($criteria);
        return $results[0] ?? null;
    }

    public function save($entity): bool
    {
        if (!$entity instanceof Album) {
            throw new \InvalidArgumentException('Expected Album instance');
        }

        if ($entity->getId()) {
            return $this->update($entity);
        }
        return $this->insert($entity);
    }

    private function insert(Album $album): bool
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO album (title, description, user_id, is_private, status, pic_count, publish_date, update_date)
            VALUES (:title, :description, :userId, :isPrivate, :status, :picCount, NOW(), NOW())
        ");

        $result = $stmt->execute([
            'title' => $album->getTitle(),
            'description' => $album->getDescription(),
            'userId' => $album->getUserId(),
            'isPrivate' => $album->isPrivate() ? 1 : 0,
            'status' => $album->getStatus(),
            'picCount' => $album->getPhotoCount()
        ]);

        if ($result) {
            $album->setId((int)$this->pdo->lastInsertId());
        }

        return $result;
    }

    private function update(Album $album): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE album SET 
                title = :title,
                description = :description,
                is_private = :isPrivate,
                status = :status,
                pic_count = :picCount,
                update_date = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            'title' => $album->getTitle(),
            'description' => $album->getDescription(),
            'isPrivate' => $album->isPrivate() ? 1 : 0,
            'status' => $album->getStatus(),
            'picCount' => $album->getPhotoCount(),
            'id' => $album->getId()
        ]);
    }

    public function delete($entity): bool
    {
        if (!$entity instanceof Album) {
            throw new \InvalidArgumentException('Expected Album instance');
        }

        return $this->deleteAlbum($entity->getId(), $entity->getUserId());
    }

    public function count(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM album");
        return (int)$stmt->fetchColumn();
    }

    public function countBy(array $criteria): int
    {
        $conditions = [];
        $params = [];

        foreach ($criteria as $field => $value) {
            $conditions[] = "$field = :$field";
            $params[$field] = $value;
        }

        $sql = "SELECT COUNT(*) FROM album WHERE " . implode(' AND ', $conditions);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    private function hydrate(array $data): Album
    {
        $album = new Album(
            $data['title'],
            $data['description'] ?? '',
            (int)$data['user_id'],
            (bool)($data['is_private'] ?? 0)
        );

        $album->setId((int)$data['id']);
        $album->setPhotoCount((int)($data['pic_count'] ?? 0));
        $album->setStatus($data['status'] ?? 'active');

        if (isset($data['publish_date'])) {
            $album->setCreatedAt(new \DateTime($data['publish_date']));
        }
        if (isset($data['update_date'])) {
            $album->setUpdatedAt(new \DateTime($data['update_date']));
        }

        return $album;
    }
}
