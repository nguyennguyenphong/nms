<?php

namespace App\Modules\Admin\Application\UseCases\Comment;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Domain\Entities\Comment;

class GetAllCommentUseCase
{
    protected CommentService $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    /** @return Comment[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
