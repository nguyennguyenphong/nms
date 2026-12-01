<?php

namespace App\Modules\Admin\Application\UseCases\Faq;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateFaqUseCase
{
    protected FaqService $service;

    public function __construct(FaqService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): FaqEntity
    {
        $entity = FaqEntity::create(
            code: (string) Str::uuid7(),
            category: isset($data['category']) ? $data['category'] : null,
            question: isset($data['question']) ? $data['question'] : null,
            answer: isset($data['answer']) ? $data['answer'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            display_order: isset($data['display_order']) ? $data['display_order'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
