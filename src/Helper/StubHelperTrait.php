<?php

declare(strict_types=1);

namespace Etel\PHPUnitDouble\Helper;

use Etel\PHPUnitDouble\Configurator\StubConfigurator;
use PHPUnit\Event\NoPreviousThrowableException;
use PHPUnit\Framework\InvalidArgumentException;
use PHPUnit\Framework\MockObject\Exception as MockObjectException;
use PHPUnit\Framework\MockObject\Stub;

/**
 * Provides extended functionality for stubs creation/configuration.
 */
trait StubHelperTrait
{
    /**
     * Creates a configurator for test stub of the specified class/interface.
     *
     * @template Instance of object
     *
     * @param class-string<Instance> $type
     *
     * @throws InvalidArgumentException
     * @throws MockObjectException
     * @throws NoPreviousThrowableException
     *
     * @phpstan-return StubConfigurator<Instance&Stub>
     */
    final public function createStubConfig(string $type): StubConfigurator
    {
        return new StubConfigurator(stub: $this->createStub($type));
    }
}
