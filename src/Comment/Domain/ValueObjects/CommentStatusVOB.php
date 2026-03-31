<?php
namespace Src\Comment\Domain\ValueObjects;

use Src\shared\Domain\ValueObjects\StringVOB;
use Src\Comment\Application\UseCases\AuthorIdVOB;

class CommentStatusVOB extends StringVOB
{
    private const VALID = ['draft', 'published', 'cancelled'];

    public function __construct(string $value = 'draft')
    {
        if(!in_array($value, self::VALID))
            throw new Exception ('PostStaut invalido' .$value);
        parent::__construct($value);
    }
}
