<?php

namespace App\Entities;

class BasicUser extends User
{
    private const MAX_UPLOADS = 10;

    public function __construct(
        string $username,
        string $email,
        string $password,
        string $bio = '',
        string $pic_url = ''
    ) {
        parent::__construct($username, $email, $password, 'basic', $bio, $pic_url);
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
        return false;
    }

    public function getPermissions(): array
    {
        return [
            'upload' => true,
            'comment' => true,
            'like' => true,
            'create_album' => true,
            'moderate' => false,
            'admin' => false
        ];
    }

    public function getRemainingUploads(): int
    {
        return max(0, self::MAX_UPLOADS - $this->uploadCount);
    }
}