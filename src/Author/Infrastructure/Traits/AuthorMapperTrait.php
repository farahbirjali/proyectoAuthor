<?php

namespace Src\Author\Infrastructure\Traits;
use Src\Author\Domain\Entities\Author;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Author\Domain\ValueObjects\FirstNameVOB;
use Src\Author\Domain\ValueObjects\LastNameVOB;
use Src\Author\Domain\ValueObjects\DateOfBirthVOB;
use Src\Author\Infrastructure\Persistence\AuthorModel;

trait AuthorMapperTrait
{
    private function toAuthorEntity(AuthorModel $row): Author 
    {
        return new Author(
            new AuthorIdVOB($row->id),
            new FirstNameVOB($row->first_name),
            new LastNameVOB($row->last_name),
            new DateOfBirthVOB($row->date_of_birth)
        );
    }
}
