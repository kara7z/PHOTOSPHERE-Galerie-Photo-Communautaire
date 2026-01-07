<?php

namespace App\Entities;

class Moderator extends User
{
    private const MAX_UPLOADS = 50;
    private array $moderationStats = [
        'posts_moderated' => 0,
        'comments_moderated' => 0,
        'users_warned' => 0
    ];

    public function __construct(
        string $username,
        string $email,
        string $password,
        string $bio = '',
        string $pic_url = ''
    ) {
        parent::__construct($username, $email, $password, 'moderator', $bio, $pic_url);
    }

    public function canUpload(): bool
    {
        return $this->uploadCount < self::MAX_UPLOADS;
    }

    public function getMaxUploads(): int
    {
        return self::MAX_UPLOADS;
    }

    public function canModerate(): bool
    {
        return true;
    }

    public function getPermissions(): array
    {
        return [
            'upload' => true,
            'comment' => true,
            'like' => true,
            'create_album' => true,
            'moderate' => true,
            'delete_posts' => true,
            'delete_comments' => true,
            'warn_users' => true,
            'ban_users' => false,
            'admin' => false
        ];
    }

    public function moderatePost(int $postId): void
    {
        $this->moderationStats['posts_moderated']++;
    }

    public function moderateComment(int $commentId): void
    {
        $this->moderationStats['comments_moderated']++;
    }

    public function warnUser(int $userId): void
    {
        $this->moderationStats['users_warned']++;
    }

    public function getModerationStats(): array
    {
        return $this->moderationStats;
    }

    public function getTotalModerationActions(): int
    {
        return array_sum($this->moderationStats);
    }
}