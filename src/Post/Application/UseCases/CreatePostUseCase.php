<?php
namespace Src\Post\Application\UseCases;

use Src\Post\Application\Ports\PostPort;
use Src\Post\Application\DTOs\CreatePostDTO;
use Src\Post\Domain\Entities\Post;
use Src\Post\Domain\ValueObjects\PostIdVOB;
use Src\Post\Domain\ValueObjects\SubjectVOB;
use Src\Post\Domain\ValueObjects\DescriptionVOB;
use Src\Post\Domain\ValueObjects\PublishDateVOB;
use Src\Author\Application\Ports\AuthorRepositoryPort;
use Src\Author\Domain\ValueObjects\AuthorIdVOB;

class CreatePostUseCase
{
    public function __construct(
        private PostPort             $posts,
        private AuthorRepositoryPort $authors
    ) {}

    public function execute(CreatePostDTO $dto): Post
    {
        $author = $this->authors->findById(new AuthorIdVOB($dto->authorId));

        if ($author === null)
            throw new \Exception('Author no encontrado');

        $post = new Post(
            new PostIdVOB(),
            new SubjectVOB($dto->subject),
            new DescriptionVOB($dto->description),
            new PublishDateVOB($dto->publishDate),
            new AuthorIdVOB($dto->authorId)
        );

        $this->posts->save($post);
        return $post;
    }
}
