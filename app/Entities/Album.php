<?php

declare(strict_types=1);

namespace App\Entities;

use App\Traits\TimestampableTrait;

class Album
{
    use TimestampableTrait;

    private ?int $id = null;
    private string $title;
    private string $description;
    private int $userId;
    private int $photoCount = 0;
    private bool $isPrivate = false;
    private string $status = 'active';

    public function __construct(
        string $title,
        string $description,
        int $userId,
        bool $isPrivate = false
    ) {
        $this->title = $title;
        $this->description = $description;
        $this->userId = $userId;
        $this->isPrivate = $isPrivate;
        $this->initializeTimestamps();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
        $this->updateTimestamps();
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
        $this->updateTimestamps();
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getPhotoCount(): int
    {
        return $this->photoCount;
    }

    public function setPhotoCount(int $count): void
    {
        $this->photoCount = $count;
    }

    public function incrementPhotoCount(): void
    {
        $this->photoCount++;
    }

    public function decrementPhotoCount(): void
    {
        if ($this->photoCount > 0) {
            $this->photoCount--;
        }
    }

    public function isPrivate(): bool
    {
        return $this->isPrivate;
    }

    public function setPrivate(bool $isPrivate): void
    {
        $this->isPrivate = $isPrivate;
        $this->updateTimestamps();
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}