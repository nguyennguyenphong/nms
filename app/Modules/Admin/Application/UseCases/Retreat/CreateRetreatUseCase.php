<?php

namespace App\Modules\Admin\Application\UseCases\Retreat;

use App\Models\TempleRetreat;
use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateRetreatUseCase
{
    protected RetreatService $service;

    public function __construct(RetreatService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): RetreatEntity
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $slug = ! empty($data['slug'])
            ? Str::slug($data['slug'])
            : (! empty($data['retreat_name']) ? generate_unique_slug(new TempleRetreat, $data['retreat_name']) : null);

        $entity = RetreatEntity::create(
            code: ! empty($data['code']) ? $data['code'] : null,
            retreat_category_id: isset($data['retreat_category_id']) ? (int) $data['retreat_category_id'] : null,
            retreat_name: isset($data['retreat_name']) ? $data['retreat_name'] : null,
            slug: $slug,
            description: isset($data['description']) ? $data['description'] : null,
            content: isset($data['content']) ? $data['content'] : null,
            start_time: ! empty($data['start_time']) ? Carbon::parse($data['start_time']) : null,
            end_time: ! empty($data['end_time']) ? Carbon::parse($data['end_time']) : null,
            max_participants: isset($data['max_participants']) ? (int) $data['max_participants'] : null,
            current_participants: isset($data['current_participants']) ? (int) $data['current_participants'] : 0,
            fee_amount: isset($data['fee_amount']) ? (int) $data['fee_amount'] : 0,
            status: isset($data['status']) ? $data['status'] : 'draft',
            thumbnail: isset($data['thumbnail']) ? $data['thumbnail'] : null,
            banner: isset($data['banner']) ? $data['banner'] : null,
            avatar: isset($data['avatar']) ? $data['avatar'] : null,
            created_by: $userId ? (int) $userId : null,
            updated_by: $userId ? (int) $userId : null
        );

        return $this->service->create($entity);
    }
}
