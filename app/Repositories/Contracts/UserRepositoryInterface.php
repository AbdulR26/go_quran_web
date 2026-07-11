<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    /**
     * Find a user by their email address.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Create a new user.
     */
    public function create(array $data): User;

    /**
     * Assign a role to a user.
     */
    public function assignRole(User $user, string $role): void;

    /**
     * Get all users.
     */
    public function all(): \Illuminate\Database\Eloquent\Collection;

    /**
     * Paginate users.
     */
    public function paginate(int $perPage = 10, array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator;

    /**
     * Find a user by their ID.
     */
    public function find(int $id): ?User;

    /**
     * Update an existing user.
     */
    public function update(User $user, array $data): User;

    /**
     * Delete a user.
     */
    public function delete(User $user): bool;

    /**
     * Sync roles for a user.
     */
    public function syncRoles(User $user, array $roles): void;
}

