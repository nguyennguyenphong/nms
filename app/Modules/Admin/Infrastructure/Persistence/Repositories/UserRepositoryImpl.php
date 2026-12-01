<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\User as UserModel;
use App\Modules\Admin\Application\Contracts\Repositories\UserRepositoryInterface;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserRepositoryImpl implements UserRepositoryInterface
{
    protected UserModel $model;

    public function __construct(UserModel $model)
    {
        $this->model = $model;
    }

    /** @return UserEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (UserModel $m) => $this->mapToEntity($m))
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
            $query->where('is_active', $filters['is_active']);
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

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (UserModel $m) => $this->mapToEntity($m));
    }

    public function getForCombobox(): array
    {
        return UserModel::query()
            ->select('id', 'username')
            ->where('is_active', 1)
            ->pluck('username', 'id')
            ->toArray();
    }

    private function mapToEntity(UserModel $m): UserEntity
    {
        return new UserEntity(
            id: $m->id,
            username: $m->username,
            email: $m->email,
            password: $m->password,
            phone: $m->phone,
            is_active: $m->is_active,
            user_avatar: $m->user_avatar,
            last_login_at: $m->last_login_at ? Carbon::parse($m->last_login_at) : null,
            last_login_ip: $m->last_login_ip,
            login_attempts: $m->login_attempts,
            locked_until: $m->locked_until ? Carbon::parse($m->locked_until) : null,
            email_verified_at: $m->email_verified_at ? Carbon::parse($m->email_verified_at) : null,
            phone_verified_at: $m->phone_verified_at ? Carbon::parse($m->phone_verified_at) : null,
            two_factor_enabled: $m->two_factor_enabled,
            two_factor_secret: $m->two_factor_secret,
            remember_token: $m->remember_token,
            image_qr: $m->image_qr,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator->username ?? null,
            updated_name: $m->updater->username ?? null
        );
    }
}
