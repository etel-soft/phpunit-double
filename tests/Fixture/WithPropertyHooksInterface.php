<?php

declare(strict_types=1);

namespace Etel\PHPUnitDoubleTests\Fixture;

interface WithPropertyHooksInterface
{
    public string $title { get; }

    public int $count { get; set; }
}
