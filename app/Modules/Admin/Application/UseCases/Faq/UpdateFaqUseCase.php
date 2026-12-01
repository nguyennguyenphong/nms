<?php

namespace App\Modules\Admin\Application\UseCases\Faq;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;
use Illuminate\Support\Facades\Auth;

class UpdateFaqUseCase
{
    protected FaqService $service;

    public function __construct(FaqService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): FaqEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = FaqEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            category: isset($data['category']) ? $data['category'] : $existing->getCategory(),
            question: isset($data['question']) ? $data['question'] : $existing->getQuestion(),
            answer: isset($data['answer']) ? $data['answer'] : $existing->getAnswer(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            display_order: isset($data['display_order']) ? $data['display_order'] : $existing->getDisplayOrder(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
