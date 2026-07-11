<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    /**
     * Find a user by their email address.
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Create a new user.
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Assign a role to a user.
     */
    public function assignRole(User $user, string $role): void
    {
        $user->assignRole($role);
    }

    /**
     * Get all users.
     */
    public function all(): \Illuminate\Database\Eloquent\Collection
    {
        return User::with('roles')->get();
    }

    /**
     * Paginate users.
     */
    public function paginate(int $perPage = 10, array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = User::with('roles');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    /**
     * Find a user by their ID.
     */
    public function find(int $id): ?User
    {
        return User::with('roles')->find($id);
    }

    /**
     * Update an existing user.
     */
    public function update(User $user, array $data): User
    {
        $user->update($data);
        return $user;
    }

    /**
     * Delete a user.
     */
    public function delete(User $user): bool
    {
        return $user->delete();
    }

    /**
     * Sync roles for a user.
     */
    public function syncRoles(User $user, array $roles): void
    {
        $user->syncRoles($roles);
    }
}

