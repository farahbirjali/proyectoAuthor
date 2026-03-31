<?php
namespace Src\Author\Domain\Entities;

use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Author\Domain\ValueObjects\FirstNameVOB;
use Src\Author\Domain\ValueObjects\LastNameVOB;
use Src\Author\Domain\ValueObjects\DateOfBirthVOB;

class Author
{
    private AuthorIdVOB    $id;
    private FirstNameVOB   $firstName;
    private LastNameVOB    $lastName;
    private DateOfBirthVOB $dateOfBirth;

    public function __construct(
        AuthorIdVOB    $id,
        FirstNameVOB   $firstName,
        LastNameVOB    $lastName,
        DateOfBirthVOB $dateOfBirth
    ) {
        $this->id          = $id;
        $this->firstName   = $firstName;
        $this->lastName    = $lastName;
        $this->dateOfBirth = $dateOfBirth;
    }

    public function fullName(): string
    {
        return $this->firstName->value() . ' ' . $this->lastName->value();
    }

    public function getId(): AuthorIdVOB             { return $this->id; }
    public function getFirstName(): FirstNameVOB     { return $this->firstName; }
    public function getLastName(): LastNameVOB       { return $this->lastName; }
    public function getDateOfBirth(): DateOfBirthVOB { return $this->dateOfBirth; }
}
