<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Faq;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;

class UpdateFaqUseCase extends BaseUseCase
{
    public function __construct(protected FaqService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): FaqEntity
    {
        $existing = $this->service->findById($id);
        $entity = FaqEntity::update(
            id: $existing->getId(),
            category: isset($data['category']) ? (string) $data['category'] : $existing->getCategory(),
            question: isset($data['question']) ? (string) $data['question'] : $existing->getQuestion(),
            answer: isset($data['answer']) ? (string) $data['answer'] : $existing->getAnswer(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : $existing->getDisplayOrder(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
