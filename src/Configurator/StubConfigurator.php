<?php

declare(strict_types=1);

namespace Etel\PHPUnitDouble\Configurator;

use PHPUnit\Framework\MockObject\InvocationStubber;
use PHPUnit\Framework\MockObject\Runtime\PropertyHook;
use PHPUnit\Framework\MockObject\Stub;
use Throwable;

/**
 * Configure stub using fluent interface.
 *
 * @template T of object
 */
final class StubConfigurator
{
    private ?InvocationStubber $lastStubber = null;

    /**
     * @param Stub&T $stub
     */
    public function __construct(private readonly Stub $stub) {}

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addGetHookedProperty(string $name, mixed $value = null): self
    {
        $this->lastStubber = $this->stub->method(PropertyHook::get($name))->willReturn($value);

        return $this;
    }

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addMethodReturns(string $name, mixed $return = null): self
    {
        $this->lastStubber = $this->stub->method($name)->willReturn($return);

        return $this;
    }

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addMethodReturnsArgument(string $name, int $argument): self
    {
        $this->lastStubber = $this->stub->method($name)->willReturnArgument($argument);

        return $this;
    }

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addMethodReturnsCallback(string $name, callable $callback): self
    {
        $this->lastStubber = $this->stub->method($name)->willReturnCallback($callback);

        return $this;
    }

    /**
     * @param non-empty-string $name
     * @param list<mixed>      $returns
     *
     * @return self<T>
     */
    public function addMethodReturnsConsecutive(string $name, array $returns): self
    {
        $this->lastStubber = $this->stub->method($name)->willReturn(...$returns);

        return $this;
    }

    /**
     * @param non-empty-string  $name
     * @param list<list<mixed>> $map
     *
     * @return self<T>
     */
    public function addMethodReturnsMap(string $name, array $map): self
    {
        $this->lastStubber = $this->stub->method($name)->willReturnMap($map);

        return $this;
    }

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addMethodReturnsSelf(string $name): self
    {
        $this->lastStubber = $this->stub->method($name)->willReturnSelf();

        return $this;
    }

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addMethodNoReturns(string $name): self
    {
        $this->lastStubber = $this->stub->method($name);

        return $this;
    }

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addMethodThrowsException(string $name, Throwable $exception): self
    {
        $this->lastStubber = $this->stub->method($name)->willThrowException($exception);

        return $this;
    }

    /**
     * @param non-empty-string $name
     *
     * @return self<T>
     */
    public function addProperty(string $name, mixed $value = null): self
    {
        $this->stub->{$name} = $value;

        return $this;
    }

    /**
     * @return mixed|T Due to PhpStorm bug we need to return mixed or we will fail IDE's inspections
     * @phpstan-return T&Stub
     */
    public function getSealedStub(): object
    {
        $this->lastStubber?->seal();

        return $this->stub;
    }

    /**
     * @return mixed|T Due to PhpStorm bug we need to return mixed or we will fail IDE's inspections
     * @phpstan-return T&Stub
     */
    public function getStub(): object
    {
        return $this->stub;
    }
}
