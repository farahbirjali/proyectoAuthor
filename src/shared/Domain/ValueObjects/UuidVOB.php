<?php
namespace Src\shared\Domain\ValueObjects;

use Illuminate\Support\Str;

class UuidVOB
{
    private string $value;

    public function __construct(?string $value = null)
    {
        $this->value = $value ?? \Ramsey\Uuid\Uuid::uuid4()->toString();
    }

    public function value(): string
    {
        return $this->value;
    }
}