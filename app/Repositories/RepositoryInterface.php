<?php

namespace App\Repositories;

interface RepositoryInterface
{
    public function find(int $id);
    public function findAll(): array;
    public function findBy(array $criteria): array;
    public function findOneBy(array $criteria);
    public function save($entity): bool;
    public function delete($entity): bool;
    public function count(): int;
    public function countBy(array $criteria): int;
}