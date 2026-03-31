<?php
namespace Src\Comment\Infrastructure\Repositories;

use Src\Comment\Application\Ports\CommentPort;
use Src\Comment\Domain\Entities\Comment;
use Src\Comment\Domain\ValueObjects\CommentIdVOB;
use Src\Comment\Infrastructure\Adapters\CommentAdapter;
use Src\Comment\Infrastructure\Persistence\CommentModel;
use Src\Comment\Infrastructure\Traits\CommentMapperTrait;
use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

class CommentPostgresRepository implements CommentPort
{
    use CommentMapperTrait;

    public function __construct(private CommentAdapter $adapter) {}

    public function save(Comment $c): void
    {
        CommentModel::updateOrCreate(
            ['id' => $c->getId()->value()],
            $this->adapter->toArray($c)
        );
    }

    public function findById(CommentIdVOB $id): ?Comment
    {
        $row = CommentModel::find($id->value());
        if (!$row) return null;
        return $this->adapter->toEntity($row);
    }

    public function findAll(): array
    {
        return CommentModel::all()->toArray();
    }

    public function findByPost(PostIdVOB $postId): array
    {
        return CommentModel::where('post_id', $postId->value())->get()->toArray();
    }

    public function delete(CommentIdVOB $id): void
    {
        CommentModel::destroy($id->value());
    }

    public function deleteByPost(PostIdVOB $postId): void
    {
        CommentModel::where('post_id', $postId->value())->delete();
    }

    public function deleteByAuthor(AuthorIdVOB $authorId): void
    {
        CommentModel::where('author_id', $authorId->value())->delete();
    }
}
