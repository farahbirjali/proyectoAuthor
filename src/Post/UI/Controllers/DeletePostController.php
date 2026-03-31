<?php

namespace Src\Post\UI\Controllers;
use App\Http\Controllers\Controller;
use Src\Post\Application\UseCases\DeletePostUseCase;
use Src\Post\Domain\ValueObjects\PostIdVOB;

class DeletePostController
{
    public function __construct(
        private DeletePostUseCase $useCase
    ) {}

    public function __invoke(string $id)
    {
        $this->useCase->execute(new PostIdVOB($id));
        return response()->json(['message' => 'Post eliminado']);
    }
}
