<?php

namespace App\Admin\Application\UseCases\Comment;

use App\Admin\Services\Comment\CommentService;

class DeleteCommentUseCase
{
    protected CommentService $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
