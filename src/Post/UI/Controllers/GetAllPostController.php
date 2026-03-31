<?php
namespace Src\Post\UI\Controllers;

use App\Http\Controllers\Controller;
use Src\Post\Application\UseCases\GetAllPostsUseCase;

class GetAllPostController extends Controller
{
    public function __construct(
        private GetAllPostsUseCase $useCase
    ) {}

    public function __invoke()
    {
        return response()->json($this->useCase->execute());
    }
}
