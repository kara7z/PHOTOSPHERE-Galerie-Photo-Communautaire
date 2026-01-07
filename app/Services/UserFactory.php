<?php

namespace App\Services;

use App\Entities\User;
use App\Entities\BasicUser;
use App\Entities\ProUser;
use App\Entities\Moderator;
use App\Entities\Administrator;

class UserFactory
{
    public static function create(
        string $role,
        string $username,
        string $email,
        string $password,
        string $bio = '',
        string $pic_url = '',
        array $options = []
    ): User {
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        return match ($role) {
            'basic' => new BasicUser(
                $username,
                $email,
                $hashedPassword,
                $bio,
                $pic_url
            ),
            'premium' => new ProUser(
                $username,
                $email,
                $hashedPassword,
                $bio,
                $pic_url,
                $options['subStart'] ?? null,
                $options['subEnd'] ?? null
            ),
            'moderator' => new Moderator(
                $username,
                $email,
                $hashedPassword,
                $bio,
                $pic_url
            ),
            'admin' => new Administrator(
                $username,
                $email,
                $hashedPassword,
                $bio,
                $pic_url
            ),
            default => throw new \InvalidArgumentException("Invalid role: $role. Valid roles are: basic, premium, moderator, admin")
        };
    }

    public static function createFromArray(array $data): User
    {
        $role = $data['role'] ?? 'basic';
        $options = [];

       
        if ($role === 'premium') {
            if (isset($data['subStart'])) {
                $options['subStart'] = is_string($data['subStart'])
                    ? new \DateTime($data['subStart'])
                    : $data['subStart'];
            }
            if (isset($data['subEnd'])) {
                $options['subEnd'] = is_string($data['subEnd'])
                    ? new \DateTime($data['subEnd'])
                    : $data['subEnd'];
            }
        }

        $user = self::create(
            $role,
            $data['username'],
            $data['email'],
            $data['password'],
            $data['bio'] ?? '',
            $data['pic_url'] ?? '',
            $options
        );

        
        if (isset($data['id'])) {
            $user->setId((int)$data['id']);
        }

        
        if (isset($data['lastLogin']) && $data['lastLogin']) {
            $lastLogin = is_string($data['lastLogin'])
                ? new \DateTime($data['lastLogin'])
                : $data['lastLogin'];
            $user->setLastLogin($lastLogin);
        }

        return $user;
    }

    
    public static function createMultiple(array $usersData): array
    {
        return array_map(
            fn($data) => self::createFromArray($data),
            $usersData
        );
    }

    
    public static function createRandom(?string $role = null): User
    {
        $roles = ['basic', 'premium', 'moderator', 'admin'];
        $role = $role ?? $roles[array_rand($roles)];

        $randomId = rand(1000, 9999);
        $username = "user_$randomId";
        $email = "user$randomId@example.com";
        $password = "password$randomId";

        $bios = [
            'Photography enthusiast',
            'Street photographer',
            'Nature lover',
            'Portrait specialist',
            'Travel photographer',
            'Landscape photographer',
            'Wildlife photographer',
            'Urban explorer'
        ];

        $options = [];
        if ($role === 'premium') {
            $options['subStart'] = new \DateTime();
            $options['subEnd'] = new \DateTime('+1 year');
        }

        return self::create(
            $role,
            $username,
            $email,
            $password,
            $bios[array_rand($bios)],
            "https://i.pravatar.cc/150?img=$randomId",
            $options
        );
    }

  
    public static function validate(array $data): array
    {
        $errors = [];

      
        if (empty($data['username'])) {
            $errors['username'] = 'Username is required';
        } elseif (strlen($data['username']) < 3) {
            $errors['username'] = 'Username must be at least 3 characters';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($data['password']) < 6) {
            $errors['password'] = 'Password must be at least 6 characters';
        }

        if (empty($data['role'])) {
            $errors['role'] = 'Role is required';
        } elseif (!in_array($data['role'], ['basic', 'premium', 'moderator', 'admin'])) {
            $errors['role'] = 'Invalid role';
        }

        return $errors;
    }

    public static function getAvailableRoles(): array
    {
        return [
            'basic' => [
                'name' => 'Basic User',
                'description' => 'Standard user with basic features',
                'max_uploads' => 10
            ],
            'premium' => [
                'name' => 'Premium User',
                'description' => 'Premium user with advanced features',
                'max_uploads' => 100
            ],
            'moderator' => [
                'name' => 'Moderator',
                'description' => 'User with moderation capabilities',
                'max_uploads' => 50
            ],
            'admin' => [
                'name' => 'Administrator',
                'description' => 'Full system access',
                'max_uploads' => -1 
            ]
        ];
    }
}
