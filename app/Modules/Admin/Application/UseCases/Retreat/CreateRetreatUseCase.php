<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Retreat;

use App\Models\TempleRetreat;
use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateRetreatUseCase extends BaseUseCase
{
    public function __construct(
        protected RetreatService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): RetreatEntity
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $slug = ! empty($data['slug'])
            ? Str::slug((string) $data['slug'])
            : (! empty($data['retreat_name']) ? generateSlug(new TempleRetreat, (string) $data['retreat_name']) : null);

        $entity = RetreatEntity::create(
            retreatCategoryId: isset($data['retreat_category_id']) ? (int) $data['retreat_category_id'] : null,
            retreatName: isset($data['retreat_name']) ? (string) $data['retreat_name'] : null,
            slug: $slug,
            description: isset($data['description']) ? (string) $data['description'] : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            startTime: ! empty($data['start_time']) ? Carbon::parse($data['start_time']) : null,
            endTime: ! empty($data['end_time']) ? Carbon::parse($data['end_time']) : null,
            maxParticipants: isset($data['max_participants']) ? (int) $data['max_participants'] : null,
            currentParticipants: isset($data['current_participants']) ? (int) $data['current_participants'] : 0,
            feeAmount: isset($data['fee_amount']) ? (float) $data['fee_amount'] : 0.0,
            status: isset($data['status']) ? (string) $data['status'] : 'draft',
            thumbnail: isset($data['thumbnail']) ? (string) $data['thumbnail'] : null,
            banner: isset($data['banner']) ? (string) $data['banner'] : null,
            avatar: isset($data['avatar']) ? (string) $data['avatar'] : null,
            createdBy: $userId ? (int) $userId : null,
            updatedBy: $userId ? (int) $userId : null
        );

        return $this->service->create($entity);
    }
}
