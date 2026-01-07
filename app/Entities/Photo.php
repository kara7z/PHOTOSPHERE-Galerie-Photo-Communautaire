<?php

declare(strict_types=1);

namespace App\Entities;

use App\Interfaces\Taggable;
use App\Interfaces\Commentable;
use App\Interfaces\Likeable;
use App\Traits\TaggableTrait;
use App\Traits\TimestampableTrait;

class Photo implements Taggable, Commentable, Likeable
{
    use TaggableTrait;
    use TimestampableTrait;

    private ?int $id = null;
    private string $title;
    private string $description;
    private string $imgUrl;
    private int $userId;
    private string $status;
    private int $likeCount = 0;
    private int $commentCount = 0;
    private int $viewCount = 0;
    private bool $isPublic = true;
    private ?int $imgSize = null;
    private ?int $imgWidth = null;
    private ?int $imgHeight = null;

    public function __construct(
        string $title,
        string $description,
        string $imgUrl,
        int $userId,
        string $status = 'published'
    ) {
        $this->title = $title;
        $this->description = $description;
        $this->imgUrl = $imgUrl;
        $this->userId = $userId;
        $this->status = $status;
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

    public function getImgUrl(): string
    {
        return $this->imgUrl;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
        $this->updateTimestamps();
    }

    public function isPublic(): bool
    {
        return $this->isPublic;
    }

    public function setPublic(bool $isPublic): void
    {
        $this->isPublic = $isPublic;
    }

    public function getImgSize(): ?int
    {
        return $this->imgSize;
    }

    public function setImgSize(?int $imgSize): void
    {
        $this->imgSize = $imgSize;
    }

    public function getImgWidth(): ?int
    {
        return $this->imgWidth;
    }

    public function setImgWidth(?int $imgWidth): void
    {
        $this->imgWidth = $imgWidth;
    }

    public function getImgHeight(): ?int
    {
        return $this->imgHeight;
    }

    public function setImgHeight(?int $imgHeight): void
    {
        $this->imgHeight = $imgHeight;
    }

    public function getViewCount(): int
    {
        return $this->viewCount;
    }

    public function incrementViewCount(): void
    {
        $this->viewCount++;
    }

    public function addComment(string $content, int $userId): int
    {
        $this->commentCount++;
        return $this->commentCount;
    }

    public function removeComment(int $commentId): bool
    {
        if ($this->commentCount > 0) {
            $this->commentCount--;
            return true;
        }
        return false;
    }

    public function getComments(): array
    {
        return [];
    }

    public function getCommentCount(): int
    {
        return $this->commentCount;
    }

    public function setCommentCount(int $count): void
    {
        $this->commentCount = $count;
    }

    public function addLike(int $userId): bool
    {
        $this->likeCount++;
        return true;
    }

    public function removeLike(int $userId): bool
    {
        if ($this->likeCount > 0) {
            $this->likeCount--;
            return true;
        }
        return false;
    }

    public function isLikedBy(int $userId): bool
    {
        return false;
    }

    public function getLikeCount(): int
    {
        return $this->likeCount;
    }

    public function setLikeCount(int $count): void
    {
        $this->likeCount = $count;
    }

    public function getLikedBy(): array
    {
        return [];
    }

    protected function loadTagsFromDatabase(): void
    {
        $this->tagsLoaded = true;
    }
}
