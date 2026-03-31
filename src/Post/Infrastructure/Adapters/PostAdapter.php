<?php
namespace Src\Post\Infrastructure\Adapters;

use Src\Post\Domain\Entities\Post;
use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Post\Domain\ValueObjects\SubjectVOB;
use Src\Post\Domain\ValueObjects\DescriptionVOB;
use Src\Post\Domain\ValueObjects\PublishDateVOB;
use Src\Post\Infrastructure\Persistence\PostModel;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

class PostAdapter
{
    public function toEntity(PostModel $row): Post
    {
        return new Post(
            new PostIdVOB($row->id),
            new SubjectVOB($row->subject),
            new DescriptionVOB($row->description),
            new PublishDateVOB($row->publish_date),
            new AuthorIdVOB($row->author_id)
        );
    }

    public function toArray(Post $p): array
    {
        return [
            'id'              => $p->getId()->value(),
            'subject'         => $p->getSubject()->value(),
            'description'     => $p->getDescription()->value(),
            'publish_date'    => $p->getPublishDate()->value(),
            'status'          => $p->getStatus()->value(),
            'author_id'       => $p->getAuthorId()->value(),
            'num_of_comments' => $p->getNumOfComments(),
        ];
    }
}
