<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Comment;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteCommentUseCase extends BaseUseCase
{
    public function __construct(protected CommentService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
