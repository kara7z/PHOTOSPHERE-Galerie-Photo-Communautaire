<?php

declare(strict_types=1);

namespace App\Traits;

trait TaggableTrait
{
    protected array $tags = [];
    protected bool $tagsLoaded = false;

    public function addTag(string $tag): void
    {
        $normalized = $this->normalizeTag($tag);
        if (!in_array($normalized, $this->tags)) {
            $this->tags[] = $normalized;
        }
    }

    public function removeTag(string $tag): void
    {
        $normalized = $this->normalizeTag($tag);
        $this->tags = array_values(array_filter($this->tags, fn($t) => $t !== $normalized));
    }

    public function getTags(): array
    {
        if (!$this->tagsLoaded) {
            $this->loadTagsFromDatabase();
        }
        return $this->tags;
    }

    public function hasTag(string $tag): bool
    {
        $normalized = $this->normalizeTag($tag);
        return in_array($normalized, $this->getTags());
    }

    public function clearTags(): void
    {
        $this->tags = [];
    }

    public function hasAllTags(array $tags): bool
    {
        foreach ($tags as $tag) {
            if (!$this->hasTag($tag)) {
                return false;
            }
        }
        return true;
    }

    public function hasAnyTag(array $tags): bool
    {
        foreach ($tags as $tag) {
            if ($this->hasTag($tag)) {
                return true;
            }
        }
        return false;
    }

    protected function normalizeTag(string $tag): string
    {
        return strtolower(trim($tag));
    }

    protected function loadTagsFromDatabase(): void
    {
        $this->tagsLoaded = true;
    }

    public function setTags(array $tags): void
    {
        $this->tags = array_map(fn($tag) => $this->normalizeTag($tag), $tags);
        $this->tagsLoaded = true;
    }
}
