<?php

declare(strict_types=1);

namespace Etel\PHPUnitDouble\Configurator;

use PHPUnit\Framework\MockObject\InvocationStubber;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Rule\InvokedCount;
use PHPUnit\Framework\MockObject\Runtime\PropertyHook;

/**
 * Configure mock.
 *
 * @template T of object
 */
final class MockConfigurator
{
    private ?InvocationStubber $lastStubber = null;

    /**
     * @param MockObject&T $mock
     */
    public function __construct(private readonly MockObject $mock) {}

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addGetHookedProperty(string $name, mixed $value = null, int $calls = 1): self
    {
        $this->lastStubber = $this->mock
            ->expects(new InvokedCount($calls))
            ->method(PropertyHook::get($name))
            ->willReturn($value);

        return $this;
    }

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addSetHookedProperty(string $name, mixed $value = null, int $calls = 1): self
    {
        $this->lastStubber = $this->mock
            ->expects(new InvokedCount($calls))
            ->method(PropertyHook::set($name))
            ->with($value);

        return $this;
    }

    /**
     * @param non-empty-string $name
     * @param null|list<mixed> $arguments
     *
     * @return self<T>
     */
    public function addMethodReturns(string $name, ?array $arguments = null, mixed $return = null, int $calls = 1): self
    {
        $this->lastStubber = $this->mock
            ->expects(new InvokedCount($calls))
            ->method($name);

        if ($arguments !== null) {
            $this->lastStubber->with(...$arguments);
        }

        $this->lastStubber->willReturn($return);

        return $this;
    }

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addProperty(string $name, mixed $value = null): self
    {
        $this->mock->{$name} = $value;

        return $this;
    }

    /**
     * @return mixed|T Due to PhpStorm bug we need to return mixed or we will fail IDE's inspections
     * @phpstan-return T&MockObject
     */
    public function getSealedMock(): object
    {
        $this->lastStubber?->seal();

        return $this->mock;
    }

    /**
     * @return mixed|T Due to PhpStorm bug we need to return mixed or we will fail IDE's inspections
     * @phpstan-return T&MockObject
     */
    public function getMock(): object
    {
        return $this->mock;
    }
}
