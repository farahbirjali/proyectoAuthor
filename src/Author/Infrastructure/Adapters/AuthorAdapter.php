<?php

namespace Src\Author\Infrastructure\Adapters;
use Src\Author\Domain\Entities\Author;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Author\Domain\ValueObjects\FirstNameVOB;
use Src\Author\Domain\ValueObjects\LastNameVOB;
use Src\Author\Domain\ValueObjects\DateOfBirthVOB;
use Src\Author\Infrastructure\Persistence\AuthorModel;

class AuthorAdapter
{
    public function toEntity(AuthorModel $row): Author
    {
        return new Author(
            new AuthorIdVOB($row->id),
            new FIrstNameVOB($row->first_name),
            new LastNameVOB($row->last_name),
            new DateOfBirthVOB($row->date_of_birth)
        );
    }
    public function toArray(Author $a): array
    {
        return[
            'id' => $a->getId()->value(),
            'first_name' => $a->getFirstName()->value(),
            'last_name' => $a->getLastName()->value(),
            'date_of_birth' => $a->getDateOfBirth()->value(),
        ];
    }
}
