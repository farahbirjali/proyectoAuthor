<?php

namespace Src\Author\Application\UseCases;
use Src\Post\Application\Ports\PostPort;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

class GetAllPostsByAuthorUseCase
{
    public function __construct(
        private PostPort $repository
    ){}
    public function execute(AuthorIdVOB $authorId)
    {
        return $this->repository->findByAuthor($authorId);
    }
}
