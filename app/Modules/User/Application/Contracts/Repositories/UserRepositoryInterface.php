<?php

namespace App\Modules\User\Application\Contracts\Repositories;

use App\Models\User;

interface UserRepositoryInterface
{
    /**
     * Find a user by their email address.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Create a new user record.
     */
    public function create(array $data): User;

    /**
     * Update an existing user record.
     */
    public function update(User $user, array $data): bool;

    /**
     * Find a user by their provider ID (e.g., for social login).
     */
    public function findByProviderId(string $providerField, string $providerId);
}
