<?php
namespace Src\Author\Infrastructure\Repositories;

use Src\Author\Application\Ports\AuthorRepositoryPort;
use Src\Author\Domain\Entities\Author;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Author\Infrastructure\Adapters\AuthorAdapter;
use Src\Author\Infrastructure\Persistence\AuthorModel;
use Src\Author\Infrastructure\Traits\AuthorMapperTrait;

class AuthorPostgresRepository implements AuthorRepositoryPort
{
    use AuthorMapperTrait;

    public function __construct(private AuthorAdapter $adapter) {}

    public function save(Author $a): void
    {
        AuthorModel::updateOrCreate(
            ['id' => $a->getId()->value()],
            $this->adapter->toArray($a)
        );
    }

    public function findById(AuthorIdVOB $id): ?Author
    {
        $row = AuthorModel::find($id->value());
        if (!$row) return null;
        return $this->adapter->toEntity($row);
    }

    public function findAll(): array
    {
        return AuthorModel::all()->toArray();
    }

    public function delete(AuthorIdVOB $id): void
    {
        AuthorModel::destroy($id->value());
    }
}
