<?php

namespace App\Admin\Application\UseCases\Comment;

use App\Admin\Domain\Entities\Comment as CommentEntity;
use App\Admin\Services\Comment\CommentService;

class GetCommentDetailUseCase
{
    protected CommentService $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): CommentEntity
    {
        return $this->service->findByCode($code);
    }
}
