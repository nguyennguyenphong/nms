<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleRule as TempleRuleModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleRuleRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleRule;
use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;

class TempleRuleRepositoryImpl extends BaseRepository implements TempleRuleRepositoryInterface
{
    protected const CONCURRENCY_MESSAGE = 'The record has been updated by another request. Please reload the page and try again.';

    protected TempleRuleModel $model;

    public function __construct(TempleRuleModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, TempleRuleEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->with(['creator', 'updater'])
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleRuleModel $model): TempleRuleEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleRuleEntity $entity): TempleRuleEntity
    {
        $model = $this->model->create([
            'motto' => $entity->getMotto(),
            'description' => $entity->getDescription(),
            'preamble' => $entity->getPreamble(),
            'general_regulations' => $entity->getGeneralRegulations(),
            'retreatant_rules' => $entity->getRetreatantRules(),
            'schedule_content' => $entity->getScheduleContent(),
            'prohibited_items' => $entity->getProhibitedItems(),
            'note' => $entity->getNote(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        $model->load(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleRuleEntity
    {
        $model = $this->model->query()->with(['creator', 'updater'])->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleRule not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleRuleEntity $entity): TempleRuleEntity
    {
        // Read the current version using the entity ID for the optimistic-lock check.
        $record = $this->model->query()
            ->select(['id', 'version'])
            ->where('id', $entity->getId())
            ->first();

        if ($record === null) {
            throw new NotFoundException('TempleInfo not found with ID: '.$entity->getId());
        }

        $internalId = $record->id;
        $dbVersion = (int) $record->version;
        $expectedVersion = $entity->getVersion();

        // Perform optimistic lock check
        $this->assertOptimisticLock($dbVersion, $expectedVersion);

        $updatedRows = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update([
                'motto' => $entity->getMotto(),
                'description' => $entity->getDescription(),
                'preamble' => $entity->getPreamble(),
                'general_regulations' => $entity->getGeneralRegulations(),
                'retreatant_rules' => $entity->getRetreatantRules(),
                'schedule_content' => $entity->getScheduleContent(),
                'prohibited_items' => $entity->getProhibitedItems(),
                'note' => $entity->getNote(),
                'is_active' => $entity->getIsActive(),
                'display_order' => $entity->getDisplayOrder(),
                'updated_by' => $entity->getUpdatedBy(),
            ]);

        if ($updatedRows === 0) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
        }

        // Retrieve the updated model by internal ID
        $updatedModel = $this->model->query()->with(['creator', 'updater'])->findOrFail($internalId);

        return $this->mapToEntity($updatedModel);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleRule with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleRuleModel $model): TempleRuleEntity
    {
        return new TempleRuleEntity(
            id: $model->id,
            motto: $model->motto,
            description: $model->description,
            preamble: $model->preamble,
            general_regulations: $model->general_regulations,
            retreatant_rules: $model->retreatant_rules,
            schedule_content: $model->schedule_content,
            prohibited_items: $model->prohibited_items,
            note: $model->note,
            is_active: $model->is_active,
            display_order: $model->display_order,
            version: (int) ($model->version ?? 1),
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator->username ?? null,
            updated_name: $model->updater->username ?? null,
        );
    }

    public function get(): ?TempleRule
    {
        $model = $this->model->query()->with(['creator', 'updater'])->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    public function hasRecord(): bool
    {
        return $this->model->query()->exists();
    }
}
