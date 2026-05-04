<?php

declare(strict_types=1);

namespace Etel\PHPUnitDouble\Helper;

use Etel\PHPUnitDouble\Configurator\MockConfigurator;
use PHPUnit\Event\NoPreviousThrowableException;
use PHPUnit\Framework\InvalidArgumentException;
use PHPUnit\Framework\MockObject\Exception as MockObjectException;
use PHPUnit\Framework\MockObject\MockObject;

/**
 * Provides extended functionality for mocks creation/configuration.
 */
trait MockHelperTrait
{
    /**
     * Creates a configurator for test mock of the specified class/interface.
     *
     * @template Instance of object
     *
     * @param class-string<Instance> $type
     *
     * @throws InvalidArgumentException
     * @throws MockObjectException
     * @throws NoPreviousThrowableException
     *
     * @phpstan-return MockConfigurator<Instance&MockObject>
     */
    final public function createMockConfig(string $type): MockConfigurator
    {
        return new MockConfigurator(mock: $this->createMock($type));
    }
}
