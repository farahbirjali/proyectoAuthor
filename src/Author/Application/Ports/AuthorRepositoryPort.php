<?php

namespace Src\Author\Application\Ports;

use Src\Author\Domain\Entities\Author;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

interface AuthorRepositoryPort
{
    //Definar que operciones existen
    public function save(Author $author): void;

    public function findById(AuthorIdVOB $id): ?Author;

    public function findAll(): array;

    public function delete(AuthorIdVOB $id): void;
    
}
