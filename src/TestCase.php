<?php

declare(strict_types=1);

namespace Etel\PHPUnitDouble;

use Etel\PHPUnitDouble\Helper\MockHelperTrait;
use Etel\PHPUnitDouble\Helper\StubHelperTrait;
use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * Can be used as base test case.
 */
abstract class TestCase extends BaseTestCase
{
    use MockHelperTrait;
    use StubHelperTrait;
}
