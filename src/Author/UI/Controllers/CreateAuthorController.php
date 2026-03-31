<?php
namespace Src\Author\UI\Controllers;

use App\Http\Controllers\Controller;
use Src\Author\Application\UseCases\CreateAuthorUseCase;
use Src\Author\Application\DTOs\CreateAuthorDTO;
use Illuminate\Http\Request;

class CreateAuthorController extends Controller
{
    public function __construct(
        private CreateAuthorUseCase $useCase
    ) {}

    public function __invoke(Request $request)
    {
        $dto = new CreateAuthorDTO(
            $request->input('first_name'),
            $request->input('last_name'),
            $request->input('date_of_birth')
        );

        $author = $this->useCase->execute($dto);

        return response()->json([
            'id'        => $author->getId()->value(),
            'full_name' => $author->fullName(),
        ], 201);
    }
}