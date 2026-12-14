<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\ExportTemplate;

use App\Modules\Admin\Application\Contracts\Repositories\ExportTemplateRepositoryInterface;
use App\Modules\Admin\Application\DTOs\ExportTemplate\ExportTemplateDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class ExportTemplateService extends BaseService
{
    public function __construct(
        protected ExportTemplateRepositoryInterface $repository,
    ) {}

    /** @return array<int, ExportTemplateEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(ExportTemplateEntity $entity): ExportTemplateEntity
    {
        return $this->transaction(fn (): ExportTemplateEntity => $this->repository->create($entity));
    }

    public function findById(int $id): ExportTemplateEntity
    {
        return $this->repository->findById($id);
    }

    public function update(ExportTemplateDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existingModel = $this->repository->findById($dto->id);

            if (! $existingModel) {
                throw new NotFoundException('ExportTemplate not found with ID: '.$dto->id);
            }

            if (! $this->hasChanges($existingModel, $dto)) {
                return new UpdateResult($existingModel, false);
            }

            $entity = ExportTemplateEntity::update(
                id: $existingModel->getId(),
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

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }

    /**
     * @param  array<string, mixed>  $filters
     */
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
        $normalizeStr = static fn (?string $value): string => $value === null ? '' : str_replace("\r\n", "\n", trim($value));

        return trim($entity->getName()) !== trim($dto->name)
            || $normalizeStr($entity->getSlug()) !== $normalizeStr($dto->slug)
            || trim($entity->getType()) !== trim($dto->type)
            || $normalizeStr($entity->getDescription()) !== $normalizeStr($dto->description)
            || $normalizeStr($entity->getHtmlContent()) !== $normalizeStr($dto->html_content)
            || $normalizeStr($entity->getCssContent()) !== $normalizeStr($dto->css_content)
            || json_encode($entity->getVariables()) !== json_encode($dto->variables)
            || trim($entity->getOrientation()) !== trim($dto->orientation)
            || trim($entity->getPaperSize()) !== trim($dto->paper_size)
            || $entity->getIsActive() !== $dto->is_active
            || $entity->getModelId() !== $dto->model_id;
    }
}
