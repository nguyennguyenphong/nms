<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\User as UserModel;
use App\Modules\Admin\Application\Contracts\Repositories\UserRepositoryInterface;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepositoryImpl extends BaseRepository implements UserRepositoryInterface
{
    protected UserModel $model;

    public function __construct(UserModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, UserEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (UserModel $model): UserEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(UserEntity $entity): UserEntity
    {
        $model = $this->model->create([
            'username' => $entity->getUsername(),
            'email' => $entity->getEmail(),
            'password' => $entity->getPassword(),
            'phone' => $entity->getPhone(),
            'is_active' => $entity->getUserStatus(),
            'user_avatar' => $entity->getUserAvatar(),
            'last_login_at' => $entity->getLastLoginAt()?->toDateTimeString(),
            'last_login_ip' => $entity->getLastLoginIp(),
            'login_attempts' => $entity->getLoginAttempts(),
            'locked_until' => $entity->getLockedUntil()?->toDateTimeString(),
            'email_verified_at' => $entity->getEmailVerifiedAt()?->toDateTimeString(),
            'phone_verified_at' => $entity->getPhoneVerifiedAt()?->toDateTimeString(),
            'two_factor_enabled' => $entity->getTwoFactorEnabled(),
            'two_factor_secret' => $entity->getTwoFactorSecret(),
            'remember_token' => $entity->getRememberToken(),
            'image_qr' => $entity->getImageQr(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        $model->load(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): UserEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('User not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(UserEntity $entity): UserEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'username' => $entity->getUsername(),
            'email' => $entity->getEmail(),
            'password' => $entity->getPassword(),
            'phone' => $entity->getPhone(),
            'is_active' => $entity->getUserStatus(),
            'user_avatar' => $entity->getUserAvatar(),
            'last_login_at' => $entity->getLastLoginAt()?->toDateTimeString(),
            'last_login_ip' => $entity->getLastLoginIp(),
            'login_attempts' => $entity->getLoginAttempts(),
            'locked_until' => $entity->getLockedUntil()?->toDateTimeString(),
            'email_verified_at' => $entity->getEmailVerifiedAt()?->toDateTimeString(),
            'phone_verified_at' => $entity->getPhoneVerifiedAt()?->toDateTimeString(),
            'two_factor_enabled' => $entity->getTwoFactorEnabled(),
            'two_factor_secret' => $entity->getTwoFactorSecret(),
            'remember_token' => $entity->getRememberToken(),
            'image_qr' => $entity->getImageQr(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();
        $model->load(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('User with identifier not found');
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $escaped = str_replace(['\\', '%'], ['\\\\', '\\%'], $search);
            $likePattern = '%'.mb_strtolower($escaped).'%';
            $query->where(function ($subQuery) use ($likePattern): void {
                $subQuery->whereRaw('LOWER(username) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(email) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(phone) like ?', [$likePattern]);
            });
        }

        if (array_key_exists('is_active', $filters) && $filters['is_active'] !== null && $filters['is_active'] !== '') {
            $isActive = filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isActive !== null) {
                $query->where('is_active', $isActive);
            }
        }

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = [
            'username',
            'email',
            'phone',
            'is_active',
            'last_login_at',
            'locked_until',
            'two_factor_enabled',
            'created_at',
            'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('updated_at', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (UserModel $model): UserEntity => $this->mapToEntity($model));
    }

    /**
     * @return array{total: int, active: int, inactive: int, locked: int, deleted: int}
     */
    public function getCounts(): array
    {
        $now = now()->toDateTimeString();
        $row = $this->model->withTrashed()
            ->selectRaw(
                'SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as total, '
                .'SUM(CASE WHEN deleted_at IS NULL AND is_active = true THEN 1 ELSE 0 END) as active, '
                .'SUM(CASE WHEN deleted_at IS NULL AND is_active = false THEN 1 ELSE 0 END) as inactive, '
                .'SUM(CASE WHEN deleted_at IS NULL AND locked_until IS NOT NULL AND locked_until > ? THEN 1 ELSE 0 END) as locked, '
                .'SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as deleted',
                [$now]
            )
            ->first();

        return [
            'total' => (int) ($row?->total ?? 0),
            'active' => (int) ($row?->active ?? 0),
            'inactive' => (int) ($row?->inactive ?? 0),
            'locked' => (int) ($row?->locked ?? 0),
            'deleted' => (int) ($row?->deleted ?? 0),
        ];
    }

    /**
     * @return array<int, string>
     */
    public function getForCombobox(): array
    {
        return UserModel::query()
            ->select('id', 'username')
            ->where('is_active', true)
            ->pluck('username', 'id')
            ->toArray();
    }

    private function mapToEntity(UserModel $model): UserEntity
    {
        return new UserEntity(
            id: $model->id,
            username: $model->username,
            email: $model->email,
            password: $model->password,
            phone: $model->phone,
            isActive: $model->is_active,
            userAvatar: $model->user_avatar,
            lastLoginAt: $this->parseCarbon($model->last_login_at),
            lastLoginIp: $model->last_login_ip,
            loginAttempts: $model->login_attempts,
            lockedUntil: $this->parseCarbon($model->locked_until),
            emailVerifiedAt: $this->parseCarbon($model->email_verified_at),
            phoneVerifiedAt: $this->parseCarbon($model->phone_verified_at),
            twoFactorEnabled: $model->two_factor_enabled,
            twoFactorSecret: $model->two_factor_secret,
            rememberToken: $model->remember_token,
            imageQr: $model->image_qr,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by,
            createdName: $model->creator->username ?? null,
            updatedName: $model->updater->username ?? null
        );
    }
}
