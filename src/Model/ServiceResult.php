<?php

declare(strict_types=1);

namespace App\Model;

/** @template T */
final class ServiceResult
{
    private function __construct(
        public readonly bool $success,
        public readonly ?string $errorMessage,
        /** @var T|null */
        public readonly mixed $data,
    ) {}

    public static function success(mixed $data = null): self
    {
        return new self(true, null, $data);
    }

    public static function failure(string $message): self
    {
        return new self(false, $message, null);
    }
}
