<?php

namespace Src\Post\UI\Controllers;
use App\Http\Controllers\Controller;
use Src\Post\Application\UseCases\GetAllCommentsByPostUseCase;
use Src\Post\Domain\ValueObjects\PostIdVOB;

class GetAllCommentsByPostController
{
    public function __construct(
        private GetAllCommentsByPostUseCase $useCase
    ) {}

    public function __invoke(string $postId)
    {
        return response()->json(
            $this->useCase->execute(new PostIdVOB($postId))
        );
    }
}
