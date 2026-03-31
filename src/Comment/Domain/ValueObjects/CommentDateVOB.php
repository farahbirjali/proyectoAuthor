<?php

namespace Src\Comment\Domain\ValueObjects;
use Src\shared\Domain\ValueObjects\StringVOB;
use Src\Comment\Application\UseCases\AuthorIdVOB;

class CommentDateVOB extends StringVOB
{
private \DateTime $value;

    public function __construct(string $date) {
        $dt = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$dt) {
            throw new Exception("Fecha inválida: $date");
        }
        $this->value = $dt;
    }

    public function value(): string {
        return $this->value->format('Y-m-d');
    }

    public function date(): \DateTime {
        return $this->value;
    }
}

