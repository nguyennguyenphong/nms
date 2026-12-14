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
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where(function ($idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['is_active'])) {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'id', 'username', 'email', 'phone', 'is_active', 'created_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (UserModel $model): UserEntity => $this->mapToEntity($model));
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
            is_active: $model->is_active,
            user_avatar: $model->user_avatar,
            last_login_at: $this->parseCarbon($model->last_login_at),
            last_login_ip: $model->last_login_ip,
            login_attempts: $model->login_attempts,
            locked_until: $this->parseCarbon($model->locked_until),
            email_verified_at: $this->parseCarbon($model->email_verified_at),
            phone_verified_at: $this->parseCarbon($model->phone_verified_at),
            two_factor_enabled: $model->two_factor_enabled,
            two_factor_secret: $model->two_factor_secret,
            remember_token: $model->remember_token,
            image_qr: $model->image_qr,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator->username ?? null,
            updated_name: $model->updater->username ?? null
        );
    }
}
