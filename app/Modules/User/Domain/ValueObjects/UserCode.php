<?php

namespace App\Modules\User\Domain\ValueObjects;

use Illuminate\Support\Str;
use RuntimeException;

final class UserCode
{
    private function __construct(
        private string $value
    ) {}

    public static function generate(): self
    {
        return new self(
            'USR-'.strtoupper(Str::random(10))
        );
    }

    public static function from(string $value): self
    {
        if (! preg_match('/^USR-[A-Z0-9]{10}$/', $value)) {
            throw new RuntimeException('Invalid UserCode');
        }

        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }
}
