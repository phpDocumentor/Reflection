<?php

declare(strict_types=1);

namespace AnonymousClass;

class Factory
{
    public function create(): object
    {
        return new class {
            public function inner(): void
            {
            }
        };
    }

    public function other(): void
    {
    }

    public const AFTER = 1;
}

class Second
{
    public function method(): void
    {
    }
}
