<?php
namespace Src\Post\Domain\ValueObjects;
use Src\shared\Domain\ValueObjects\StringVOB;
class PostStatusVOB extends StringVOB
{
    private const VALID = ['draft', 'published', 'cancelled'];
    public function __construct(string $value = 'draft')
    {
        if (!in_array($value, self::VALID))
            throw new \Exception('PostStatus inválido');
        parent::__construct($value);
    }
}
