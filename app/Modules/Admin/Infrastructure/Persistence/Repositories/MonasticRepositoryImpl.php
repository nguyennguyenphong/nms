<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Monastic as MonasticModel;
use App\Modules\Admin\Application\Contracts\Repositories\MonasticRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Monastic as MonasticEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\ProvidesSoftDeleteStats;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class MonasticRepositoryImpl extends BaseRepository implements MonasticRepositoryInterface
{
    use ProvidesSoftDeleteStats;

    protected const CONCURRENCY_MESSAGE = 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.';

    protected MonasticModel $model;

    public function __construct(MonasticModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, MonasticEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, MonasticModel> $models */
        $models = $this->model
            ->with(['creator', 'updater'])
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (MonasticModel $model): MonasticEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(MonasticEntity $entity): MonasticEntity
    {
        $attributes = [
            'version' => 1,
            'user_id' => $entity->getUserId(),
            'dharma_name' => $entity->getDharmaName(),
            'full_name' => $entity->getFullName(),
            'han_nom_name' => $entity->getHanNomName(),
            'lineage_sect' => $entity->getLineageSect(),
            'teacher_name' => $entity->getTeacherName(),
            'gender' => $entity->getGender(),
            'role_at_temple' => $entity->getRoleAtTemple(),
            'rank_title' => $entity->getRankTitle(),
            'avatar' => $entity->getAvatar(),
            'display_order' => $entity->getDisplayOrder() ?? 1,
            'is_current' => $entity->getIsCurrent() ?? true,
            'is_published' => $entity->getIsPublished() ?? true,
            'is_deceased' => $entity->getIsDeceased() ?? false,
            'date_of_death' => $entity->getDateOfDeath(),
            'ordination_date' => $entity->getOrdinationDate()?->toDateString(),
            'precept_date' => $entity->getPreceptDate()?->toDateString(),
            'education_level' => $entity->getEducationLevel(),
            'biography' => $entity->getBiography(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);
        $model->load(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): MonasticEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $id)
            ->first();
        if ($model === null) {
            throw new NotFoundException('Monastic not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(MonasticEntity $entity): MonasticEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('Monastic not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        $this->assertOptimisticLock($dbVersion, $expectedVersion);

        $model->fill([
            'version' => $dbVersion + 1,
            'user_id' => $entity->getUserId(),
            'dharma_name' => $entity->getDharmaName(),
            'full_name' => $entity->getFullName(),
            'han_nom_name' => $entity->getHanNomName(),
            'lineage_sect' => $entity->getLineageSect(),
            'teacher_name' => $entity->getTeacherName(),
            'gender' => $entity->getGender(),
            'role_at_temple' => $entity->getRoleAtTemple(),
            'rank_title' => $entity->getRankTitle(),
            'avatar' => $entity->getAvatar(),
            'display_order' => $entity->getDisplayOrder() ?? 1,
            'is_current' => $entity->getIsCurrent() ?? true,
            'is_published' => $entity->getIsPublished() ?? true,
            'is_deceased' => $entity->getIsDeceased() ?? false,
            'date_of_death' => $entity->getDateOfDeath(),
            'ordination_date' => $entity->getOrdinationDate()?->toDateString(),
            'precept_date' => $entity->getPreceptDate()?->toDateString(),
            'education_level' => $entity->getEducationLevel(),
            'biography' => $entity->getBiography(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();
        $model->load(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Monastic with identifier not found');
        }

        return (bool) $model->delete();
    }

    private function mapToEntity(MonasticModel $model): MonasticEntity
    {
        return new MonasticEntity(
            id: $model->id,
            user_id: $model->user_id,
            dharma_name: $model->dharma_name,
            full_name: $model->full_name,
            han_nom_name: $model->han_nom_name,
            lineage_sect: $model->lineage_sect,
            teacher_name: $model->teacher_name,
            gender: $model->gender,
            role_at_temple: $model->role_at_temple,
            rank_title: $model->rank_title,
            avatar: $model->avatar,
            display_order: (int) ($model->display_order ?? 1),
            is_current: $model->is_current,
            is_published: $model->is_published,
            is_deceased: $model->is_deceased,
            date_of_death: $this->parseNullableInt($model->date_of_death),
            ordination_date: $this->parseCarbon($model->ordination_date),
            precept_date: $this->parseCarbon($model->precept_date),
            education_level: $model->education_level,
            biography: $model->biography,
            version: (int) ($model->version ?? 1),
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->username ?? $model->creator?->id ?? '-',
            updated_name: $model->updater?->username ?? $model->updater?->id ?? '-',
        );
    }

    public function getTotalMonastics(): int
    {
        return $this->model->query()->where('is_current', true)->count();
    }

    public function getTotalRecords(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('is_published', false)->count();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $rawSearch = trim((string) $filters['search']);
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
            $search = '%'.$escapedSearch.'%';
            $normalized = Str::lower($rawSearch);
            $ascii = Str::ascii($normalized);

            $query->where(function (Builder $subQuery) use ($search, $rawSearch, $normalized, $ascii): void {
                $subQuery->where(function (Builder $idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('dharma_name', 'like', $search)
                    ->orWhere('full_name', 'like', $search)
                    ->orWhere('han_nom_name', 'like', $search)
                    ->orWhere('lineage_sect', 'like', $search)
                    ->orWhere('teacher_name', 'like', $search)
                    ->orWhere('gender', 'like', $search)
                    ->orWhere('rank_title', 'like', $search)
                    ->orWhere('role_at_temple', 'like', $search)
                    ->orWhere('education_level', 'like', $search)
                    ->orWhere('date_of_death', 'like', $search)
                    ->orWhere('ordination_date', 'like', $search)
                    ->orWhere('precept_date', 'like', $search)
                    ->orWhere('created_at', 'like', $search)
                    ->orWhere('updated_at', 'like', $search)
                    ->orWhereHas('user', function (Builder $userQuery) use ($search): void {
                        $userQuery->where('username', 'like', $search)
                            ->orWhere('email', 'like', $search)
                            ->orWhere('phone', 'like', $search)
                            ->orWhere(function (Builder $idQuery) use ($search): void {
                                $searchId = trim((string) $search, '%');
                                if (is_numeric($searchId)) {
                                    $idQuery->where('id', (int) $searchId);
                                }
                            });
                    })
                    ->orWhereHas('creator', function (Builder $creatorQuery) use ($search): void {
                        $creatorQuery->where('username', 'like', $search)
                            ->orWhere('email', 'like', $search)
                            ->orWhere('phone', 'like', $search)
                            ->orWhere(function (Builder $idQuery) use ($search): void {
                                $searchId = trim((string) $search, '%');
                                if (is_numeric($searchId)) {
                                    $idQuery->where('id', (int) $searchId);
                                }
                            });
                    })
                    ->orWhereHas('updater', function (Builder $updaterQuery) use ($search): void {
                        $updaterQuery->where('username', 'like', $search)
                            ->orWhere('email', 'like', $search)
                            ->orWhere('phone', 'like', $search)
                            ->orWhere(function (Builder $idQuery) use ($search): void {
                                $searchId = trim((string) $search, '%');
                                if (is_numeric($searchId)) {
                                    $idQuery->where('id', (int) $searchId);
                                }
                            });
                    });

                if (is_numeric($rawSearch)) {
                    $subQuery->orWhere('display_order', (int) $rawSearch);
                }

                if (
                    in_array($normalized, ['tăng', 'male', 'monk'], true)
                    || $ascii === 'tang'
                ) {
                    $subQuery->orWhere('gender', 'male');
                } elseif (
                    in_array($normalized, ['ni', 'ni sư', 'ni trưởng'], true)
                    || in_array($ascii, ['female', 'nun'], true)
                ) {
                    $subQuery->orWhere('gender', 'female');
                }

                if (
                    in_array($normalized, ['công khai', 'published'], true)
                    || $ascii === 'cong khai'
                ) {
                    $subQuery->orWhere('is_published', true);
                } elseif (
                    in_array($normalized, ['ẩn', 'hidden', 'unpublished'], true)
                ) {
                    $subQuery->orWhere('is_published', false);
                }

                if (
                    in_array($normalized, ['hiện diện', 'resident'], true)
                    || $ascii === 'hien dien'
                ) {
                    $subQuery->orWhere('is_current', true);
                } elseif (
                    in_array($normalized, ['đã rời đi', 'transferred'], true)
                    || $ascii === 'da roi di'
                ) {
                    $subQuery->orWhere('is_current', false);
                }

                if (
                    preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches)
                    && checkdate((int) $matches[2], (int) $matches[1], (int) $matches[3])
                ) {
                    $date = sprintf('%04d-%02d-%02d', (int) $matches[3], (int) $matches[2], (int) $matches[1]);
                    $subQuery->orWhereDate('ordination_date', $date)
                        ->orWhereDate('precept_date', $date)
                        ->orWhereDate('created_at', $date)
                        ->orWhereDate('updated_at', $date);
                }
            });
        }

        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = ($filters['sort_dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

        $allowedSorts = [
            'id', 'version', 'dharma_name', 'full_name', 'han_nom_name', 'lineage_sect', 'teacher_name',
            'gender', 'rank_title', 'role_at_temple', 'education_level', 'ordination_date', 'precept_date',
            'date_of_death', 'display_order', 'is_current', 'is_published', 'is_deceased', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc');
        }

        if ($sortBy !== 'id') {
            $query->orderBy('id', 'desc');
        }

        $perPage = is_numeric($filters['per_page'] ?? null) && (int) $filters['per_page'] > 0
            ? min($this->resolvePerPage($filters), 200)
            : 10;

        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (MonasticModel $model): MonasticEntity => $this->mapToEntity($model));
    }
}
