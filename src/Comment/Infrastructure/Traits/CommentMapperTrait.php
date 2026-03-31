<?php
namespace Src\Comment\Infrastructure\Traits;

use Src\Comment\Domain\Entities\Comment;
use Src\Comment\Domain\ValueObjects\CommentIdVOB;
use Src\Comment\Domain\ValueObjects\DescriptionVOB;
use Src\Comment\Domain\ValueObjects\CommentDateVOB;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Post\Domain\ValueObjects\PostIdVOB;

trait CommentMapperTrait
{
    private function toCommentEntity($row): Comment
    {
        return new Comment(
            new CommentIdVOB($row->id),
            new DescrptionVOB($row->description),
            new AuthorIdVOB($row->author_id),
            new PostIdVOB($row->post_id),
            new CommentDate($row->comment_date)
        );
    }
}
