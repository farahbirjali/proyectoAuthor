<?php
namespace Src\Comment\UI\Controllers;

use App\Http\Controllers\Controller;
use Src\Comment\Application\UseCases\CreateCommentUseCase;
use Src\Comment\Application\DTOs\CreateCommentDTO;
use Illuminate\Http\Request;

class CreateCommentController extends Controller
{
    public function __construct(private CreateCommentUseCase $useCase) {}

    public function __invoke(Request $request)
    {
        try {
            $dto = new CreateCommentDTO(
                $request->input('description'),
                $request->input('author_id'),
                $request->input('post_id'),
                date('Y-m-d')
            );

            $comment = $this->useCase->execute($dto);

            return response()->json([
                'id' => $comment->getId()->value(),
                'status' => $comment->getStatus()->value(),
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }
}