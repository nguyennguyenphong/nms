<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNotificationTemplate as TempleNotificationTemplateModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationTemplateRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TempleNotificationTemplateRepositoryImpl implements TempleNotificationTemplateRepositoryInterface
{
    protected TempleNotificationTemplateModel $model;

    public function __construct(TempleNotificationTemplateModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleNotificationTemplateEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->with(['creator', 'updater'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleNotificationTemplateModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $like = '%'.$escapedSearch.'%';
            $query->where(function ($searchQuery) use ($like) {
                $searchQuery->where(function ($idQuery) use ($like): void {
                    $searchId = trim((string) $like, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('name', 'like', $like)
                    ->orWhere('slug', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('channel', 'like', $like)
                    ->orWhere('subject', 'like', $like)
                    ->orWhereHas('creator', function ($userQuery) use ($like) {
                        $userQuery->where('name', 'like', $like)
                            ->orWhere('username', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    });
            });
        }

        if (isset($filters['channel']) && $filters['channel'] !== '' && $filters['channel'] !== 'all') {
            $query->where('channel', $filters['channel']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '' && $filters['is_active'] !== null) {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        $allowedSorts = ['id', 'id', 'name', 'channel', 'is_active', 'created_at', 'updated_at'];
        $sortBy = in_array($filters['sort_by'] ?? '', $allowedSorts, true)
            ? $filters['sort_by']
            : 'id';
        $sortDirection = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $perPage = (int) ($filters['per_page'] ?? 10);
        $perPage = $perPage > 0 && $perPage <= 200 ? $perPage : 10;
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->orderBy($sortBy, $sortDirection)
            ->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleNotificationTemplateModel $model) => $this->mapToEntity($model));
    }

    public function getTotalTemplates(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalInactiveTemplates(): int
    {
        return $this->model->query()->where('is_active', false)->count();
    }

    public function getTotalDeletedTemplates(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function create(TempleNotificationTemplateEntity $entity): TempleNotificationTemplateEntity
    {
        $model = $this->model->create([
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'channel' => $entity->getChannel(),
            'subject' => $entity->getSubject(),
            'email_content' => $entity->getEmailContent(),
            'sms_content' => $entity->getSmsContent(),
            'push_content' => $entity->getPushContent(),
            'in_app_content' => $entity->getInAppContent(),
            'variables' => $entity->getVariables(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->load(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleNotificationTemplateEntity
    {
        $model = $this->model->query()->with(['creator', 'updater'])->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleNotificationTemplate not found by code: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleNotificationTemplateEntity $entity): TempleNotificationTemplateEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'channel' => $entity->getChannel(),
            'subject' => $entity->getSubject(),
            'email_content' => $entity->getEmailContent(),
            'sms_content' => $entity->getSmsContent(),
            'push_content' => $entity->getPushContent(),
            'in_app_content' => $entity->getInAppContent(),
            'variables' => $entity->getVariables(),
            'is_active' => $entity->getIsActive(),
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
            throw new NotFoundException('TempleNotificationTemplate with identifier not found');
        }

        return (bool) $model->delete();
    }

    private function mapToEntity(TempleNotificationTemplateModel $m): TempleNotificationTemplateEntity
    {
        return new TempleNotificationTemplateEntity(
            id: $m->id,
            slug: $m->slug,
            name: $m->name,
            description: $m->description,
            channel: $m->channel,
            subject: $m->subject,
            email_content: $m->email_content,
            sms_content: $m->sms_content,
            push_content: $m->push_content,
            in_app_content: $m->in_app_content,
            variables: $m->variables,
            is_active: $m->is_active,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->name ?? $m->creator?->full_name ?? $m->creator?->username,
            updated_name: $m->updater?->name ?? $m->updater?->full_name ?? $m->updater?->username,
        );
    }
}
