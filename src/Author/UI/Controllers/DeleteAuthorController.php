<?php

namespace Src\Author\UI\Controllers;


use App\Http\Controllers\Controller;
use Src\Author\Application\UseCases\DeleteAuthorUseCase;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

class DeleteAuthorController extends Controller
{

    public function __construct(
        private DeleteAuthorUseCase $useCase
    ){}

    public function __invoke(string $id)
    {
        $this->useCase->execute(new AuthorIdVOB($id));
        return response()->json(['message' => 'Author eliminado']);
    }
}
