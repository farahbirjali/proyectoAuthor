<?php
namespace Src\Author\Application\UseCases;

use Src\Author\Application\Ports\AuthorRepositoryPort;
use Src\Author\Application\DTOs\CreateAuthorDTO;
use Src\Author\Domain\Entities\Author;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Author\Domain\ValueObjects\FirstNameVOB;
use Src\Author\Domain\ValueObjects\LastNameVOB;
use Src\Author\Domain\ValueObjects\DateOfBirthVOB;

class CreateAuthorUseCase
{
    //recibe 
    public function __construct(
        private AuthorRepositoryPort $repository
    ) {}

    public function execute(CreateAuthorDTO $dto): Author
    {
        $author = new Author(
            new AuthorIdVOB(),
            new FirstNameVOB($dto->firstName),
            new LastNameVOB($dto->lastName),
            new DateOfBirthVOB($dto->dateOfBirth)
        );

        $this->repository->save($author);
        return $author;
    }
}