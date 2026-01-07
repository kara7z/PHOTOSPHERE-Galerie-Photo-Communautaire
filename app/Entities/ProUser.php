<?php

namespace App\Entities;

class ProUser extends User
{
    private const MAX_UPLOADS = 100;
    private ?\DateTime $subStart;
    private ?\DateTime $subEnd;

    public function __construct(
        string $username,
        string $email,
        string $password,
        string $bio = '',
        string $pic_url = '',
        ?\DateTime $subStart = null,
        ?\DateTime $subEnd = null
    ) {
        parent::__construct($username, $email, $password, 'premium', $bio, $pic_url);
        $this->subStart = $subStart ?? new \DateTime();
        $this->subEnd = $subEnd;
    }

    public function canUpload(): bool
    {
        return $this->isSubscriptionActive() && $this->uploadCount < self::MAX_UPLOADS;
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
            'admin' => false,
            'priority_support' => true,
            'advanced_stats' => true,
            'watermark_removal' => true
        ];
    }

    public function isSubscriptionActive(): bool
    {
        if ($this->subEnd === null) {
            return true; 
        }

        $now = new \DateTime();
        return $now >= $this->subStart && $now <= $this->subEnd;
    }

    public function getSubStart(): ?\DateTime
    {
        return $this->subStart;
    }

    public function getSubEnd(): ?\DateTime
    {
        return $this->subEnd;
    }

    public function setSubStart(\DateTime $subStart): void
    {
        $this->subStart = $subStart;
    }

    public function setSubEnd(?\DateTime $subEnd): void
    {
        $this->subEnd = $subEnd;
    }

    public function renewSubscription(int $months = 1): void
    {
        if ($this->subEnd === null || $this->subEnd < new \DateTime()) {
            $this->subEnd = new \DateTime();
        }
        $this->subEnd->modify("+{$months} months");
    }

    public function getRemainingUploads(): int
    {
        return max(0, self::MAX_UPLOADS - $this->uploadCount);
    }
}