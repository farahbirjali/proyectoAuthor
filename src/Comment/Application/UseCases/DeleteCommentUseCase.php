<?php

namespace Src\Comment\Application\UseCases;
use Src\Comment\Application\Ports\CommentPort;
use Src\Comment\Domain\ValueObjects\CommentIdVOB;
use Src\Post\Application\Ports\PostPort;
use Exception;

class DeleteCommentUseCase
{
    public function __construct(
    private CommentPort $comments,
    private PostPort $posts
    ){}

    public function execute(CommentIdVOB $id): void 
    {
        $comment = $this->comments->findById($id);

        if($comment == null)
            throw new Exception('Comment no encontrado');

        //aqui descrementar
        $post = $this->posts->findById($comment->getPostId());
        if ($post !== null) {
            $post->decrementComments();
            $this->posts->save($post);
        }

        $this->comments->delete($id);
        
    }
}
