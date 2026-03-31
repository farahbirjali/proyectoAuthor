<?php
namespace Src\shared\Domain\ValueObjects;

class StringVOB
{
    private string $value;

    public function __construct(string $value)
    {
        if (empty(trim($value)))
            throw new \InvalidArgumentException('Value cannot be empty');
        $this->value = $value;
    }

    public function value(): string { return $this->value; }
}