<?php
namespace Src\Comment\Application\UseCases;

use Src\Comment\Application\Ports\CommentPort;
use Src\Comment\Application\DTOs\CreateCommentDTO;
use Src\Comment\Domain\Entities\Comment;
use Src\Comment\Domain\ValueObjects\CommentIdVOB;
use Src\Comment\Domain\ValueObjects\DescriptionVOB;
use Src\Comment\Domain\ValueObjects\CommentDateVOB;
use Src\Post\Application\Ports\PostPort;
use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

class CreateCommentUseCase
{
    public function __construct(
        private CommentPort $comments,
        private PostPort $posts
    ) {}

    public function execute(CreateCommentDTO $dto): Comment {
        // Buscar post
        $post = $this->posts->findById(new PostIdVOB($dto->postId));
        if (!$post) throw new \Exception("Post no encontrado");

        // Crear comentario sin AuthorIdVOB (usamos string directo)
        $comment = new Comment(
            new CommentIdVOB(),
            new DescriptionVOB($dto->description),
            new AuthorIdVOB($dto->authorId),
            new PostIdVOB($dto->postId),
            new CommentDateVOB($dto->commentDate) // debe ser string
        );

        $this->comments->save($comment);
        $post->incrementComments();
        $this->posts->save($post);

        return $comment;
    }
}