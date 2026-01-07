<?php

namespace App\Entities;

class Administrator extends User
{
    private const MAX_UPLOADS = -1; 
    private array $adminActions = [];

    public function __construct(
        string $username,
        string $email,
        string $password,
        string $bio = '',
        string $pic_url = ''
    ) {
        parent::__construct($username, $email, $password, 'admin', $bio, $pic_url);
    }

    public function canUpload(): bool
    {
        return true; 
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
            'ban_users' => true,
            'admin' => true,
            'manage_users' => true,
            'manage_roles' => true,
            'system_settings' => true,
            'view_analytics' => true,
            'database_access' => true
        ];
    }

    public function hasPermission(string $permission): bool
    {
        $permissions = $this->getPermissions();
        return isset($permissions[$permission]) && $permissions[$permission];
    }

    public function logAdminAction(string $action, array $details = []): void
    {
        $this->adminActions[] = [
            'action' => $action,
            'details' => $details,
            'timestamp' => new \DateTime()
        ];
    }

    public function getAdminActions(): array
    {
        return $this->adminActions;
    }

    public function promoteUser(User $user, string $newRole): bool
    {
        $allowedRoles = ['basic', 'premium', 'moderator', 'admin'];
        if (!in_array($newRole, $allowedRoles)) {
            return false;
        }

        $this->logAdminAction('promote_user', [
            'user_id' => $user->getId(),
            'old_role' => $user->getRole(),
            'new_role' => $newRole
        ]);

        return true;
    }

    public function deleteUser(int $userId): void
    {
        $this->logAdminAction('delete_user', ['user_id' => $userId]);
    }

    public function deletePost(int $postId): void
    {
        $this->logAdminAction('delete_post', ['post_id' => $postId]);
    }

    public function banUser(int $userId, string $reason, ?\DateTime $until = null): void
    {
        $this->logAdminAction('ban_user', [
            'user_id' => $userId,
            'reason' => $reason,
            'until' => $until ? $until->format('Y-m-d H:i:s') : 'permanent'
        ]);
    }
}