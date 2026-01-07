<?php

namespace App\Repositories;

use App\Entities\User;
use App\Entities\BasicUser;
use App\Entities\ProUser;
use App\Entities\Moderator;
use App\Entities\Administrator;
use PDO;
use PDOException;

class UserRepository implements RepositoryInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

   
    public function find(int $id): ?User
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM user WHERE id = :id
        ");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? $this->hydrateUser($data) : null;
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM user ORDER BY id ASC");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($data) => $this->hydrateUser($data), $results);
    }

    
    public function findBy(array $criteria): array
    {
        $conditions = [];
        $params = [];

        foreach ($criteria as $field => $value) {
            $conditions[] = "$field = :$field";
            $params[$field] = $value;
        }

        $sql = "SELECT * FROM user WHERE " . implode(' AND ', $conditions);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($data) => $this->hydrateUser($data), $results);
    }

    
    public function findOneBy(array $criteria): ?User
    {
        $results = $this->findBy($criteria);
        return $results[0] ?? null;
    }

    
    public function findByEmail(string $email): ?User
    {
        return $this->findOneBy(['email' => $email]);
    }

    
    public function findByUsername(string $username): ?User
    {
        return $this->findOneBy(['username' => $username]);
    }

   
    public function findByRole(string $role): array
    {
        return $this->findBy(['role' => $role]);
    }

   
    public function save($user): bool
    {
        if (!$user instanceof User) {
            throw new \InvalidArgumentException('Expected User instance');
        }

        try {
            if (method_exists($user, 'getId') && $user->getId()) {
                return $this->update($user);
            } else {
                return $this->insert($user);
            }
        } catch (PDOException $e) {
            error_log("Error saving user: " . $e->getMessage());
            return false;
        }
    }

    private function insert(User $user): bool
    {
        $reflection = new \ReflectionClass($user);
        $passwordProperty = $reflection->getProperty('password');
        $passwordProperty->setAccessible(true);
        $password = $passwordProperty->getValue($user);

        $sql = "INSERT INTO user (username, email, password, bio, pic_url, role";
        $values = "VALUES (:username, :email, :password, :bio, :pic_url, :role";
        $params = [
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'password' => $password,
            'bio' => $user->getBio(),
            'pic_url' => $user->getPicUrl(),
            'role' => $user->getRole()
        ];

       
        if ($user instanceof ProUser) {
            $sql .= ", subStart, subEnd";
            $values .= ", :subStart, :subEnd";
            $params['subStart'] = $user->getSubStart() ? $user->getSubStart()->format('Y-m-d') : null;
            $params['subEnd'] = $user->getSubEnd() ? $user->getSubEnd()->format('Y-m-d') : null;
        }

        $sql .= ") " . $values . ")";

        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute($params);

        if ($result) {
            $user->setId((int)$this->pdo->lastInsertId());
        }

        return $result;
    }

    
    private function update(User $user): bool
    {
        $sql = "UPDATE user SET 
                username = :username,
                email = :email,
                bio = :bio,
                pic_url = :pic_url,
                uploadCount = :uploadCount";

        $params = [
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'bio' => $user->getBio(),
            'pic_url' => $user->getPicUrl(),
            'uploadCount' => $user->getUploadCount(),
            'id' => $user->getId()
        ];

        // Add lastLogin if set
        if ($user->getLastLogin()) {
            $sql .= ", lastLogin = :lastLogin";
            $params['lastLogin'] = $user->getLastLogin()->format('Y-m-d H:i:s');
        }

        // Add subscription dates for ProUser
        if ($user instanceof ProUser) {
            $sql .= ", subStart = :subStart, subEnd = :subEnd";
            $params['subStart'] = $user->getSubStart() ? $user->getSubStart()->format('Y-m-d') : null;
            $params['subEnd'] = $user->getSubEnd() ? $user->getSubEnd()->format('Y-m-d') : null;
        }

        $sql .= " WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

   
    public function delete($user): bool
    {
        if (!$user instanceof User) {
            throw new \InvalidArgumentException('Expected User instance');
        }

        try {
            $stmt = $this->pdo->prepare("DELETE FROM user WHERE id = :id");
            return $stmt->execute(['id' => $user->getId()]);
        } catch (PDOException $e) {
            error_log("Error deleting user: " . $e->getMessage());
            return false;
        }
    }

    
    public function count(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM user");
        return (int)$stmt->fetchColumn();
    }

   
    public function countBy(array $criteria): int
    {
        $conditions = [];
        $params = [];

        foreach ($criteria as $field => $value) {
            $conditions[] = "$field = :$field";
            $params[$field] = $value;
        }

        $sql = "SELECT COUNT(*) FROM user WHERE " . implode(' AND ', $conditions);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

  
    private function hydrateUser(array $data): User
    {
        $password = $data['password'];
        
        $user = match ($data['role']) {
            'basic' => new BasicUser(
                $data['username'],
                $data['email'],
                '',
                $data['bio'] ?? '',
                $data['pic_url'] ?? ''
            ),
            'premium' => new ProUser(
                $data['username'],
                $data['email'],
                '',
                $data['bio'] ?? '',
                $data['pic_url'] ?? '',
                isset($data['subStart']) && $data['subStart'] ? new \DateTime($data['subStart']) : null,
                isset($data['subEnd']) && $data['subEnd'] ? new \DateTime($data['subEnd']) : null
            ),
            'moderator' => new Moderator(
                $data['username'],
                $data['email'],
                '',
                $data['bio'] ?? '',
                $data['pic_url'] ?? ''
            ),
            'admin' => new Administrator(
                $data['username'],
                $data['email'],
                '',
                $data['bio'] ?? '',
                $data['pic_url'] ?? ''
            ),
            default => throw new \RuntimeException("Unknown role: {$data['role']}")
        };

        $reflection = new \ReflectionClass($user);
        $passwordProperty = $reflection->getProperty('password');
        $passwordProperty->setAccessible(true);
        $passwordProperty->setValue($user, $password);

        $user->setId((int)$data['id']);

        if (isset($data['lastLogin']) && $data['lastLogin']) {
            $user->setLastLogin(new \DateTime($data['lastLogin']));
        }

        for ($i = 0; $i < ($data['uploadCount'] ?? 0); $i++) {
            $user->incrementUploadCount();
        }

        return $user;
    }

   
    public function getTopUploaders(int $limit = 10): array
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM user 
            ORDER BY uploadCount DESC 
            LIMIT :limit
        ");
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($data) => $this->hydrateUser($data), $results);
    }

    
    public function getInactiveUsers(\DateTime $since): array
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM user 
            WHERE lastLogin < :since OR lastLogin IS NULL
        ");
        $stmt->execute(['since' => $since->format('Y-m-d H:i:s')]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($data) => $this->hydrateUser($data), $results);
    }
}