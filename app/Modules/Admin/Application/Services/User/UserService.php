<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\User;

use App\Modules\Admin\Application\Contracts\Repositories\UserRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService extends BaseService
{
    public function __construct(
        protected UserRepositoryInterface $users
    ) {}

    /**
     * @return array<int, UserEntity>
     */
    public function getAll(): array
    {
        return $this->users->getAll();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->users->getPaginated($filters);
    }

    public function create(UserEntity $entity): UserEntity
    {
        return $this->transaction(fn (): UserEntity => $this->users->create($entity));
    }

    public function findById(int $id): UserEntity
    {
        return $this->users->findById($id);
    }

    public function update(UserEntity $entity): UserEntity
    {
        return $this->transaction(fn (): UserEntity => $this->users->update($entity));
    }

    public function updateWithDirtyCheck(UserEntity $existing, UserEntity $next, bool $hasNewPassword = false): UpdateResult
    {
        if (! $hasNewPassword && ! $this->hasChanges($existing, $next)) {
            return new UpdateResult($existing, false);
        }

        $updated = $this->transaction(fn (): UserEntity => $this->users->update($next));

        return new UpdateResult($updated, true);
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->users->delete($id));
    }

    /**
     * @return array{total: int, active: int, inactive: int, locked: int, deleted: int}
     */
    public function getCounts(): array
    {
        return $this->users->getCounts();
    }

    private function hasChanges(UserEntity $existing, UserEntity $next): bool
    {
        return trim($existing->getUsername()) !== trim($next->getUsername())
            || trim(mb_strtolower($existing->getEmail())) !== trim(mb_strtolower($next->getEmail()))
            || trim((string) $existing->getPhone()) !== trim((string) $next->getPhone())
            || $existing->getUserStatus() !== $next->getUserStatus()
            || $existing->getTwoFactorEnabled() !== $next->getTwoFactorEnabled()
            || $existing->getUserAvatar() !== $next->getUserAvatar()
            || $existing->getImageQr() !== $next->getImageQr()
            || $existing->getLockedUntil()?->toDateTimeString() !== $next->getLockedUntil()?->toDateTimeString();
    }

    /**
     * @return array<int, mixed>
     */
    public function getUsersForCombobox(): array
    {
        return $this->users->getForCombobox();
    }
}
