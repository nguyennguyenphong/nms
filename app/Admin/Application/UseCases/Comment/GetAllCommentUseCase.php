<?php

namespace App\Admin\Application\UseCases\Comment;

use App\Admin\Domain\Entities\Comment;
use App\Admin\Services\Comment\CommentService;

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
