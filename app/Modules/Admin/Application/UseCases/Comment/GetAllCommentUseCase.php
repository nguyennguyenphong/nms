<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Comment;

use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Comment;

class GetAllCommentUseCase extends BaseUseCase
{
    public function __construct(protected CommentService $service) {}

    /**
     * @return array<int, Comment>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
