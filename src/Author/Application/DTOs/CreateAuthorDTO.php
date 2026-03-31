<?php

namespace Src\Author\Application\DTOs;

class CreateAuthorDTO
{
    //para transportar los datos del request al UseCase
    public function __construct(
        
        public readonly string $firstName,

        public readonly string $lastName,

        public readonly string $dateOfBirth
        
    ){}
}
