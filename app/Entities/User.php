<?php

namespace App\Entities;

abstract class User
{
    protected int $id;
    protected string $username;
    protected string $email;
    protected string $password;
    protected string $bio;
    protected string $pic_url;
    protected string $role;
    protected \DateTime $creation_date;
    protected ?\DateTime $lastLogin;
    protected int $uploadCount;

    public function __construct(
        string $username,
        string $email,
        string $password,
        string $role,
        string $bio = '',
        string $pic_url = ''
    ) {
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->bio = $bio;
        $this->pic_url = $pic_url;
        $this->creation_date = new \DateTime();
        $this->lastLogin = null;
        $this->uploadCount = 0;
    }

    // Getters
    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getBio(): string
    {
        return $this->bio;
    }

    public function getPicUrl(): string
    {
        return $this->pic_url;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getCreationDate(): \DateTime
    {
        return $this->creation_date;
    }

    public function getLastLogin(): ?\DateTime
    {
        return $this->lastLogin;
    }

    public function getUploadCount(): int
    {
        return $this->uploadCount;
    }

    // Setters
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setBio(string $bio): void
    {
        $this->bio = $bio;
    }

    public function setPicUrl(string $pic_url): void
    {
        $this->pic_url = $pic_url;
    }

    public function setLastLogin(\DateTime $lastLogin): void
    {
        $this->lastLogin = $lastLogin;
    }

    public function incrementUploadCount(): void
    {
        $this->uploadCount++;
    }

 
    abstract public function canUpload(): bool;
    abstract public function getMaxUploads(): int;
    abstract public function canModerate(): bool;
    abstract public function getPermissions(): array;

    public function updateLastLogin(): void
    {
        $this->lastLogin = new \DateTime();
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    public function setPassword(string $password): void
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }
}