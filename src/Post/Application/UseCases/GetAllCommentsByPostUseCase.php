<?php

namespace Src\Post\Application\UseCases;

use Src\Comment\Application\Ports\CommentPort;
use Src\Post\Domain\ValueObjects\PostIdVOB;

class GetAllCommentsByPostUseCase
{
    public function __construct(
        private CommentPort $repository
    ){}
    public function execute(PostIdVOB $postId): array 
    {
        return $this->repository->findByPost($postId);
    }
}
