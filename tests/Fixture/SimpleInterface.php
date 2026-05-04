<?php

declare(strict_types=1);

namespace Etel\PHPUnitDoubleTests\Fixture;

interface SimpleInterface
{
    public function getValue(): mixed;

    public function transform(mixed $input): mixed;

    public function getByKey(string $key): mixed;

    public function getMany(): mixed;

    public function identity(): mixed;

    public function noReturn(): void;

    public function throwable(): void;
}
