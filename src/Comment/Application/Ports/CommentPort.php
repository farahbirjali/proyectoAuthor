<?php

namespace Src\Comment\Application\Ports;
use Src\Comment\Domain\Entities\Comment;
use Src\Comment\Domain\ValueObjects\CommentIdVOB;
use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Author\Domain\Entities\Author;

interface CommentPort
{
    public function save(Comment $comment): void;

    public function findById(CommentIdVOB $id): ?Comment;

    public function findAll(): array;

    public function findByPost(PostIdVOB $postId): array;

    public function delete(CommentIdVOB $id): void;

    public function deleteByPost(PostIdVOB $postId): void;

    public function deleteByAuthor(AuthorIdVOB $authorId): void;
}
