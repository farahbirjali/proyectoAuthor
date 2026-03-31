<?php
namespace Src\Post\Application\UseCases;

use Src\Post\Application\Ports\PostPort;

class GetAllPostsUseCase
{
    public function __construct(
        private PostPort $repository
    ) {}

    public function execute(): array
    {
        return $this->repository->findAll();
    }
}
