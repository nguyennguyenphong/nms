<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\TempleRule;
use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\TempleRuleRepositoryInterface;
use App\Models\TempleRule as TempleRuleModel;
use Carbon\Carbon;

class TempleRuleRepositoryImpl implements TempleRuleRepositoryInterface
{
    protected TempleRuleModel $model;

    public function __construct(TempleRuleModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleRuleEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->with(['creator', 'updater'])
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleRuleModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(TempleRuleEntity $entity): TempleRuleEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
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

    public function findByCode(string $code): TempleRuleEntity
    {
        $model = $this->model->query()->with(['creator', 'updater'])->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('TempleRule not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleRuleEntity $entity): TempleRuleEntity
    {
        // Query the database to find the internal ID and version based on the external code
        $record = $this->model->query()
            ->select(['id', 'version'])
            ->where('code', $entity->getCode())
            ->first();

        if ($record === null) {
            throw new NotFoundException('TempleInfo not found by code: '.$entity->getCode());
        }

        $internalId = $record->id;
        $dbVersion = (int) $record->version;
        $expectedVersion = $entity->getVersion();

        // Perform optimistic lock check
        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
        }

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

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleRule with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleRuleModel $m): TempleRuleEntity
    {
        return new TempleRuleEntity(
            id: $m->id,
            code: $m->code,
            motto: $m->motto,
            description: $m->description,
            preamble: $m->preamble,
            general_regulations: $m->general_regulations,
            retreatant_rules: $m->retreatant_rules,
            schedule_content: $m->schedule_content,
            prohibited_items: $m->prohibited_items,
            note: $m->note,
            is_active: $m->is_active,
            display_order: $m->display_order,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator->username ?? null,
            created_code: $m->creator->code ?? null,
            updated_name: $m->updater->username ?? null,
            updated_code: $m->updater->code ?? null
        );
    }

    public function get(): ?TempleRule
    {
        $m = $this->model->query()->with(['creator', 'updater'])->first();

        return $m ? $this->mapToEntity($m) : null;
    }

    public function hasRecord(): bool
    {
        return $this->model->query()->exists();
    }
}
