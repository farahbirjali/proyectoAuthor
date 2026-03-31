<?php

namespace Src\Author\UI\Controllers;
use App\Http\Controllers\Controller;
use Src\Author\Application\UseCases\GetAllPostsByAuthorUseCase;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

class GetAllPostsByAuthorController extends Controller
{
    public function __construct(
        private GetAllPostsByAuthorUseCase $useCase
    ){}

    public function __invoke(string $authorId)
    {
        return response()->json(
        $this->useCase->execute(new AuthorIdVOB($authorId))
        );
    }
}
