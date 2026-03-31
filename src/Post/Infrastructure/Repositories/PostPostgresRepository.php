<?php
namespace Src\Post\Infrastructure\Repositories;

use Src\Post\Application\Ports\PostPort;
use Src\Post\Domain\Entities\Post;
use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Post\Infrastructure\Adapters\PostAdapter;
use Src\Post\Infrastructure\Persistence\PostModel;
use Src\Post\Infrastructure\Trait\PostMapperTrait;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

class PostPostgresRepository implements PostPort
{
    use PostMapperTrait;

    public function __construct(private PostAdapter $adapter) {}

    public function save(Post $p): void
    {
        PostModel::updateOrCreate(
            ['id' => $p->getId()->value()],
            $this->adapter->toArray($p)
        );
    }

    public function findById(PostIdVOB $id): ?Post
    {
        $row = PostModel::find($id->value());
        if (!$row) return null;
        return $this->adapter->toEntity($row);
    }

    // getAll devuelve array plano para el JSON
    public function findAll(): array
    {
        return PostModel::all()->toArray();
    }

    // findByAuthor devuelve entidades para los UseCases
    public function findByAuthor(AuthorIdVOB $authorId): array
    {
        return PostModel::where('author_id', $authorId->value())
            ->get()
            ->map(fn($row) => $this->adapter->toEntity($row))
            ->toArray();
    }

    public function delete(PostIdVOB $id): void
    {
        PostModel::destroy($id->value());
    }

    public function deleteByAuthor(AuthorIdVOB $authorId): void
    {
        PostModel::where('author_id', $authorId->value())->delete();
    }
}
