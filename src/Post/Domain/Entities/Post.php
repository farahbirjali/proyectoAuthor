<?php
namespace Src\Post\Domain\Entities;

use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Post\Domain\ValueObjects\SubjectVOB;
use Src\Post\Domain\ValueObjects\DescriptionVOB;
use Src\Post\Domain\ValueObjects\PublishDateVOB;
use Src\Post\Domain\ValueObjects\PostStatusVOB;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

class Post
{
    private PostIdVOB $id;
    private SubjectVOB $subject;
    private DescriptionVOB $description;
    private PublishDateVOB $publishDate;
    private PostStatusVOB $status;
    private AuthorIdVOB $authorId;
    private int $numOfComments;

    public function __construct(PostIdVOB $id, SubjectVOB $subject, DescriptionVOB $description, PublishDateVOB $publishDate, AuthorIdVOB $authorId)
    {
        $this->id = $id;
        $this->subject = $subject;
        $this->description = $description;
        $this->publishDate = $publishDate;
        $this->authorId = $authorId;
        $this->status = new PostStatusVOB("draft");
        $this->numOfComments = 0;
    }

    public function publish(): void 
    { if ($this->status->value() === "cancelled") 
    throw new \Exception("Post cancelado"); $this->status = new PostStatusVOB("published"); }
    public function cancel(): void 
    { $this->status = new PostStatusVOB("cancelled"); }
    public function incrementComments(): void { $this->numOfComments++; }
    public function decrementComments(): void { if ($this->numOfComments > 0) $this->numOfComments--; }
    public function getId(): PostIdVOB { return $this->id; }
    public function getSubject(): SubjectVOB { return $this->subject; }
    public function getDescription(): DescriptionVOB { return $this->description; }
    public function getPublishDate(): PublishDateVOB { return $this->publishDate; }
    public function getStatus(): PostStatusVOB { return $this->status; }
    public function getAuthorId(): AuthorIdVOB { return $this->authorId; }
    public function getNumOfComments(): int { return $this->numOfComments; }
}
