<?php

namespace App\Modules\Admin\Application\Services\ExportTemplate;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\ExportTemplate\ExportTemplateDTO;
use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\ExportTemplateRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ExportTemplateService
{
    protected ExportTemplateRepositoryInterface $repository;

    public function __construct(ExportTemplateRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return ExportTemplateEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(ExportTemplateEntity $entity): ExportTemplateEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): ExportTemplateEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(ExportTemplateDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existingModel = $this->repository->findByCode($dto->code);

            if (! $existingModel) {
                throw new NotFoundException('ExportTemplate not found by code: '.$dto->code);
            }

            if (! $this->hasChanges($existingModel, $dto)) {
                return new UpdateResult($existingModel, false);
            }

            $entity = ExportTemplateEntity::update(
                id: $existingModel->getId(),
                code: $dto->code,
                name: $dto->name,
                slug: $dto->slug,
                type: $dto->type,
                description: $dto->description,
                html_content: $dto->html_content,
                css_content: $dto->css_content,
                variables: $dto->variables,
                orientation: $dto->orientation,
                paper_size: $dto->paper_size,
                is_active: $dto->is_active,
                updated_by: $dto->updated_by,
                model_id: $dto->model_id
            );

            $updated = $this->repository->update($entity);

            return new UpdateResult($updated, true);
        });
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function getTotalTemplates(): int
    {
        return $this->repository->getTotalTemplates();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    private function hasChanges(ExportTemplateEntity $entity, ExportTemplateDTO $dto): bool
    {
        $normalizeStr = fn (?string $s) => $s === null ? '' : str_replace("\r\n", "\n", trim($s));

        return trim($entity->getName()) !== trim($dto->name)
            || $normalizeStr($entity->getSlug()) !== $normalizeStr($dto->slug)
            || trim($entity->getType()) !== trim($dto->type)
            || $normalizeStr($entity->getDescription()) !== $normalizeStr($dto->description)
            || $normalizeStr($entity->getHtmlContent()) !== $normalizeStr($dto->html_content)
            || $normalizeStr($entity->getCssContent()) !== $normalizeStr($dto->css_content)
            || json_encode($entity->getVariables()) !== json_encode($dto->variables)
            || trim($entity->getOrientation()) !== trim($dto->orientation)
            || trim($entity->getPaperSize()) !== trim($dto->paper_size)
            || (int) $entity->getIsActive() !== (int) $dto->is_active
            || $entity->getModelId() !== $dto->model_id;
    }
}
