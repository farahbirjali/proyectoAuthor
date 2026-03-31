<?php

namespace Src\Post\Application\UseCases;

use Src\Post\Application\Ports\PostPort;
use Src\Comment\Application\Ports\CommentPort;
use Src\Post\Domain\ValueObjects\PostIdVOB;

class DeletePostUseCase
{
    public function __construct(
        private PostPort $repository
    ){}
    public function execute(PostIdVOB $id): void 
    {
        $this->comments->deleteByPost($id);
        $this->repository->delete($id);
    }
}
