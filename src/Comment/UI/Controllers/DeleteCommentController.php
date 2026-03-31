<?php

namespace Src\Comment\UI\Controllers;
use App\Http\Controllers\Controller;
use Src\Comment\Application\UseCases\DeleteCommentUseCase;
use Src\Comment\Domain\ValueObjects\CommentIdVOB;

class DeleteCommentController extends Controller
{
    public function __construct(private DeleteCommentUseCase $useCase) {}

    public function __invoke(string $id)
    {
        $this->useCase->execute(new CommentIdVOB($id));
        return response()->json(['message' => 'Comment eliminado']);
    }
}
