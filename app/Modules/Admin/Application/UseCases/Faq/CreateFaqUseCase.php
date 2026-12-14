<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Faq;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;

class CreateFaqUseCase extends BaseUseCase
{
    public function __construct(protected FaqService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): FaqEntity
    {
        $authId = $this->resolveAuthId();

        $entity = FaqEntity::create(
            category: isset($data['category']) ? (string) $data['category'] : null,
            question: isset($data['question']) ? (string) $data['question'] : null,
            answer: isset($data['answer']) ? (string) $data['answer'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
