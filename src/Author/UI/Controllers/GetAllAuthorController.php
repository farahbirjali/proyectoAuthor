<?php
namespace Src\Author\UI\Controllers;

use App\Http\Controllers\Controller;
use Src\Author\Application\UseCases\GetAllAuthorsUseCase;

class GetAllAuthorController extends Controller
{
    public function __construct(
        private GetAllAuthorsUseCase $useCase
    ) {}

    public function __invoke()
    {
        return response()->json($this->useCase->execute());
    }
}
