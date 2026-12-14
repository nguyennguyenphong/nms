<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Comment;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;

class GetCommentDetailUseCase extends BaseUseCase
{
    public function __construct(protected CommentService $service) {}

    public function execute(int $id): CommentEntity
    {
        return $this->service->findById($id);
    }
}
