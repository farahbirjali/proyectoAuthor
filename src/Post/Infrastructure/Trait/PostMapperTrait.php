<?php

namespace Src\Post\Infrastructure\Trait;

use Src\Post\Domain\Entities\Post;
use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Post\Domain\ValueObjects\SubjectVOB;
use Src\Post\Domain\ValueObjects\DescriptionVOB;
use Src\Post\Domain\ValueObjects\PublishDateVOB;
use Src\Post\Infrastructure\Persistence\PostModel;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

trait PostMapperTrait
{
    private function toPostEntity(PostModel $row): Post 
    {
        return new Post(
            new PostIdVOB($row->id),
            new SubjectVOB($row->subject),
            new DescriptionVOB($row->description),
            new PublishDateVOB($row->publish_date),
            new AuthorIdVOB($row->author_id)
        );
    }
}
