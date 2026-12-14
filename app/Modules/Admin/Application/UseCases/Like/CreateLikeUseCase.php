<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Like;

use App\Modules\Admin\Application\Services\Like\LikeService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Like as LikeEntity;

class CreateLikeUseCase extends BaseUseCase
{
    public function __construct(protected LikeService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): LikeEntity
    {
        $entity = LikeEntity::create(
            likeableType: isset($data['likeable_type']) ? (string) $data['likeable_type'] : null,
            likeableId: isset($data['likeable_id']) ? (int) $data['likeable_id'] : null,
            userId: isset($data['user_id']) ? (int) $data['user_id'] : null,
            reactionType: isset($data['reaction_type']) ? (string) $data['reaction_type'] : null
        );

        return $this->service->create($entity);
    }
}
