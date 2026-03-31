<?php

namespace Src\Author\Application\UseCases;

use Src\Author\Application\Ports\AuthorRepositoryPort;

class GetAllAuthorsUseCase
{
    public function __construct(
        private AuthorRepositoryPort $repository
    ){}
    public function execute()
    {
        return $this->repository->findAll();
    }
}
