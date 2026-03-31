<?php

namespace Src\Comment\Domain\Entities;
use Src\Comment\Domain\ValueObjects\CommentIdVOB;
use Src\Comment\Domain\ValueObjects\DescriptionVOB;
use Src\Comment\Domain\ValueObjects\CommentStatusVOB;
use Src\Comment\Domain\ValueObjects\CommentDateVOB;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Post\Domain\ValueObjects\PostIdVOB;

class Comment
{
    private CommentIdVOB $id;
    private DescriptionVOB $description;
    private AuthorIdVOB $authorId;
    private PostIdVOB $postId;
    private CommentStatusVOB $status;
    private CommentDateVOB $commentDate;

    public function __construct(
        CommentIdVOB $id,
        DescriptionVOB $description,
        AuthorIdVOB $authorId,
        PostIdVOB $postId,
        CommentDateVOB $commentDate
    ){
        $this->id = $id;
        $this->description = $description;
        $this->authorId = $authorId;
        $this->postId = $postId;
        $this->commentDate = $commentDate;
        $this->status = new CommentStatusVOB('draft');
    }

    public function publish(): void {
        $this->status = new CommentStatusVOB('published');
    }

    public function cancel(): void {
        $this->status = new CommentStatusVOB('cancelled');
    }

    public function getId(): CommentIdVOB { return $this->id; }
    public function getDescription(): DescriptionVOB { return $this->description; }
    public function getAuthorId(): AuthorIdVOB { return $this->authorId; }
    public function getPostId(): PostIdVOB { return $this->postId; }
    public function getStatus(): CommentStatusVOB { return $this->status; }
    public function getCommentDate(): CommentDateVOB { return $this->commentDate; }
}
