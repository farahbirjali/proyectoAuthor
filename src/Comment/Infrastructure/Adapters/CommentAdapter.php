<?php

namespace Src\Comment\Infrastructure\Adapters;
use Src\Comment\Domain\Entities\Comment;
use Src\Comment\Domain\ValueObjects\CommentIdVOB;
use Src\Comment\Domain\ValueObjects\DescriptionVOB;
use Src\Comment\Domain\ValueObjects\CommentStatusVOB;
use Src\Comment\Domain\ValueObjects\CommentDateVOB;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Comment\Infrastructure\Persistence\CommentModel;

class CommentAdapter
{
    public function toEntity(CommentModel $row): Comment
    {
        return new Comment(
            new CommentIdVOB($row->id),
            new DescriptionVOB($row->description),
            new AuthorIdVOB($row->author_id),
            new PostIdVOB($row->post_id),
            new CommentDateVOB($row->comment_date)
        );
    }

    public function toArray(Comment $c): array
    {
        return [
            'id'           => $c->getId()->value(),
            'description'  => $c->getDescription()->value(),
            'author_id'    => $c->getAuthorId()->value(),
            'post_id'      => $c->getPostId()->value(),
            'status'       => $c->getStatus()->value(),
            'comment_date' => $c->getCommentDate()->value(),
        ];
    }
}

