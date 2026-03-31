<?php
namespace Src\Comment\UI\Controllers;

use App\Http\Controllers\Controller;
use Src\Comment\Application\UseCases\GetAllCommentsUseCase;

class GetAllCommentController extends Controller
{
    public function __construct(
        private GetAllCommentsUseCase $useCase
    ) {}

    public function __invoke()
    {
        return response()->json($this->useCase->execute());
    }
}
