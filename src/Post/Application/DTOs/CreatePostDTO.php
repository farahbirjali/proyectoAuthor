<?php

namespace Src\Post\Application\DTOs;

class CreatePostDTO
{
    public function __construct(
        public readonly string $subject,

        public readonly string $description,

        public readonly string $publishDate,

        public readonly string $authorId
    ){}
}
