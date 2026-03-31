<?php

namespace Src\Author\Application\UseCases;
use Src\Author\Application\Ports\AuthorRepositoryPort;
use Src\Post\Application\Ports\PostPort;
use Src\Comment\Application\Ports\CommentPort;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;
use Src\Post\Domain\Entities\Post;

class DeleteAuthorUseCase
{
    public function __construct(
        private AuthorRepositoryPort $repository,
        private PostPort $posts,
        private CommentPort $comments
    ){}
    public function execute(AuthorIdVOB $id)
    {
       // busco todos los posts del author primero 
        $authorPosts = $this->posts->findByAuthor($id);

        // por cada post eliminado sus comentarios 
        foreach($authorPosts as $post){
            $this->comments->deleteByPost($post->getId());
        }

        //elimino todos los posts del author
        $this->posts->deleteByAuthor($id);

        // elimino todos los comentarios del author
        $this->comments->deleteByAuthor($id);

        //elimino el author
        $this->repository->delete($id);
    }
}
