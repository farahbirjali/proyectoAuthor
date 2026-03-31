<?php
namespace Src\Post\Application\Ports;

use Src\Post\Domain\Entities\Post;
use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

interface PostPort
{
    public function save(Post $post): void;
    public function findById(PostIdVOB $id): ?Post;
    public function findAll(): array;
    public function findByAuthor(AuthorIdVOB $authorId): array;
    public function delete(PostIdVOB $id): void;
    public function deleteByAuthor(AuthorIdVOB $authorId): void;
}
