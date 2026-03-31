<?php

namespace Src\Comment\Application\UseCases;

use Src\Comment\Application\Ports\CommentPort;
use Src\Comment\Domain\Entities\Comment;

class GetAllCommentsUseCase
{
    public function __construct(
        private CommentPort $comments
    ) {}

    public function execute(): array
    {
        return $this->comments->findAll();
    }
}
