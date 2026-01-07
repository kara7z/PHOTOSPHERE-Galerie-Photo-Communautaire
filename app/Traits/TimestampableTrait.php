<?php

declare(strict_types=1);

namespace App\Traits;

use DateTimeInterface;
use DateTime;

trait TimestampableTrait
{
    protected ?DateTimeInterface $createdAt = null;
    protected ?DateTimeInterface $updatedAt = null;

    public function initializeTimestamps(): void
    {
        $this->createdAt = new DateTime();
        $this->updatedAt = new DateTime();
    }

    public function updateTimestamps(): void
    {
        $this->updatedAt = new DateTime();
    }

    public function getCreatedAt(?string $format = null)
    {
        if ($this->createdAt === null) {
            return null;
        }
        return $format ? $this->createdAt->format($format) : $this->createdAt;
    }

    public function getUpdatedAt(?string $format = null)
    {
        if ($this->updatedAt === null) {
            return null;
        }
        return $format ? $this->updatedAt->format($format) : $this->updatedAt;
    }

    public function setCreatedAt(DateTimeInterface $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function setUpdatedAt(DateTimeInterface $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }
}