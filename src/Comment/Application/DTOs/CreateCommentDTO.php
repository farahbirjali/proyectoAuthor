<?php

namespace Src\Comment\Application\DTOs;

class CreateCommentDTO
{
    public function __construct(
        public string $description,
        public string $authorId,
        public string $postId,
        public string $commentDate // string 'YYYY-MM-DD'
    ) {}
}