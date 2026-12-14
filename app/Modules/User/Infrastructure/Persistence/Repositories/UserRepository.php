<?php

namespace App\Modules\User\Infrastructure\Persistence\Repositories;

use App\Models\User;
use App\Modules\User\Application\Contracts\Repositories\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    /**
     * Summary of findByEmail
     *
     * @return object|User|null
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Summary of create
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Summary of update
     *
     * @return bool|int
     */
    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    /**
     * Find a user by their specific social provider column and account ID.
     *
     * @param  string  $providerField  (e.g., 'google_id', 'facebook_id')
     * @param  string  $providerId  (The unique ID returned from Socialite)
     */
    public function findByProviderId(string $providerField, string $providerId): ?User
    {
        return User::where($providerField, $providerId)->first();
    }
}
