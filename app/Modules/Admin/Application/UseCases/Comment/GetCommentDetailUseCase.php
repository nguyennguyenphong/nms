<?php

namespace App\Modules\Admin\Application\UseCases\Comment;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;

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
