<?php
namespace Src\Post\UI\Controllers;

use App\Http\Controllers\Controller;
use Src\Post\Application\UseCases\CreatePostUseCase;
use Src\Post\Application\DTOs\CreatePostDTO;
use Illuminate\Http\Request;

class CreatePostController extends Controller
{
    public function __construct(
        private CreatePostUseCase $useCase
    ) {}

    public function __invoke(Request $request)
    {
        $dto = new CreatePostDTO(
            $request->input('subject'),
            $request->input('description'),
            $request->input('publish_date'),
            $request->input('author_id')
        );

        $post = $this->useCase->execute($dto);

        return response()->json([
            'id'     => $post->getId()->value(),
            'status' => $post->getStatus()->value(),
        ], 201);
    }
}
