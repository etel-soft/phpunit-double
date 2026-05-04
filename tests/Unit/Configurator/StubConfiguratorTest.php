<?php

declare(strict_types=1);

namespace Etel\PHPUnitDoubleTests\Unit\Configurator;

use Etel\PHPUnitDouble\Configurator\StubConfigurator;
use Etel\PHPUnitDouble\Helper\StubHelperTrait;
use Etel\PHPUnitDouble\TestCase;
use Etel\PHPUnitDoubleTests\Fixture\ClassWithProperty;
use Etel\PHPUnitDoubleTests\Fixture\SimpleInterface;
use Etel\PHPUnitDoubleTests\Fixture\WithPropertyHooksInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\MockObject\TestDoubleSealedException;
use RuntimeException;

use function mb_strtoupper;

/**
 * @internal
 */
#[CoversClass(StubConfigurator::class)]
#[CoversClass(TestCase::class)]
#[CoversTrait(StubHelperTrait::class)]
final class StubConfiguratorTest extends TestCase
{
    #[Test]
    #[TestDox('Method createStubConfig() returns StubConfigurator')]
    public function testCreateStubConfigReturnsConfigurator(): void
    {
        $config = $this->createStubConfig(type: SimpleInterface::class);

        /* @noinspection PhpConditionAlreadyCheckedInspection */
        /* @noinspection UnnecessaryAssertionInspection */
        $this->assertInstanceOf(StubConfigurator::class, $config);
    }

    #[Test]
    #[TestDox('Method addMethodReturns() stubs a method to return a value')]
    public function testAddMethodReturnsValue(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'getValue', return: 42)
            ->getSealedStub();

        $this->assertSame(42, $stub->getValue());
    }

    #[Test]
    #[TestDox('Method addMethodReturns() stubs a method to return null when no value is given')]
    public function testAddMethodReturnsNullByDefault(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'getValue')
            ->getSealedStub();

        $this->assertNull($stub->getValue());
    }

    #[Test]
    #[TestDox('Method addMethodReturnsArgument() stubs a method to return one of its arguments')]
    public function testAddMethodReturnsArgument(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodReturnsArgument(name: 'transform', argument: 0)
            ->getSealedStub();

        $this->assertSame('hello', $stub->transform('hello'));
    }

    #[Test]
    #[TestDox('Method addMethodReturnsCallback() stubs a method to invoke a callback')]
    public function testAddMethodReturnsCallback(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodReturnsCallback(
                name: 'transform',
                callback: static fn (string $input): string => mb_strtoupper(string: $input)
            )
            ->getSealedStub();

        $this->assertSame('HELLO', $stub->transform('hello'));
    }

    #[Test]
    #[TestDox('Method addMethodReturnsConsecutive() stubs a method to return different values on consecutive calls')]
    public function testAddMethodReturnsConsecutive(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodReturnsConsecutive(name: 'getValue', returns: [10, 20, 30])
            ->getSealedStub();

        $this->assertSame(10, $stub->getValue());
        $this->assertSame(20, $stub->getValue());
        $this->assertSame(30, $stub->getValue());
    }

    #[Test]
    #[TestDox('Method addMethodReturnsMap() stubs a method to return a value based on its argument')]
    public function testAddMethodReturnsMap(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodReturnsMap(name: 'getByKey', map: [
                ['foo', 'bar'],
                ['baz', 'qux'],
            ])
            ->getSealedStub();

        $this->assertSame('bar', $stub->getByKey('foo'));
        $this->assertSame('qux', $stub->getByKey('baz'));
    }

    #[Test]
    #[TestDox('Method addMethodReturnsSelf() stubs a method to return the stub itself')]
    public function testAddMethodReturnsSelf(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodReturnsSelf(name: 'identity')
            ->getSealedStub();

        $this->assertSame($stub, $stub->identity());
    }

    #[Test]
    #[TestDox('Method addMethodNoReturns() stubs a method without configuring a return value')]
    #[DoesNotPerformAssertions]
    public function testAddMethodNoReturns(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodNoReturns(name: 'noReturn')
            ->getSealedStub();

        $stub->noReturn();
    }

    #[Test]
    #[TestDox('Method addMethodThrowsException() stubs a method to throw an exception')]
    public function testAddMethodThrowsException(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodThrowsException(name: 'throwable', exception: new RuntimeException(message: 'boom'))
            ->getSealedStub();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('boom');

        $stub->throwable();
    }

    #[Test]
    #[TestDox('Method addGetHookedProperty() stubs a property getter hook to return a value')]
    public function testAddGetHookedProperty(): void
    {
        $stub = $this->createStubConfig(type: WithPropertyHooksInterface::class)
            ->addGetHookedProperty(name: 'title', value: 'Hello')
            ->getSealedStub();

        $this->assertSame('Hello', $stub->title);
    }

    #[Test]
    #[TestDox('Method addProperty() sets a property on the stub')]
    public function testAddProperty(): void
    {
        $stub = $this->createStubConfig(type: ClassWithProperty::class)
            ->addProperty(name: 'extra', value: 'dynamic')
            ->getSealedStub();

        $this->assertSame('dynamic', $stub->extra);
    }

    #[Test]
    #[TestDox('Method getStub() returns the underlying stub without sealing')]
    public function testGetStubReturnsStubInstance(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'getValue', return: 1)
            ->getStub();

        $this->assertInstanceOf(Stub::class, $stub);

        $stub->method('transform');
    }

    #[Test]
    #[TestDox('Method getSealedStub() seals the last stubber and returns the stub')]
    public function testGetSealedStubReturnsSealedStubInstance(): void
    {
        $stub = $this->createStubConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'getValue', return: 1)
            ->getSealedStub();

        $this->assertInstanceOf(Stub::class, $stub);

        $this->expectException(TestDoubleSealedException::class);

        $stub->method('transform');
    }

    #[Test]
    #[TestDox('Method configuration methods return the configurator for chaining')]
    public function testMethodConfigurationMethodsAreFluent(): void
    {
        $config = $this->createStubConfig(type: SimpleInterface::class);

        $this->assertSame($config, $config->addMethodReturns(name: 'getValue', return: 1));
        $this->assertSame($config, $config->addMethodReturnsArgument(name: 'transform', argument: 0));
        $this->assertSame($config, $config->addMethodReturnsCallback(name: 'getMany', callback: static fn () => null));
        $this->assertSame($config, $config->addMethodReturnsConsecutive(name: 'getMany', returns: [1]));
        $this->assertSame($config, $config->addMethodReturnsMap(name: 'getByKey', map: []));
        $this->assertSame($config, $config->addMethodReturnsSelf(name: 'identity'));
        $this->assertSame($config, $config->addMethodNoReturns(name: 'noReturn'));
        $this->assertSame(
            $config,
            $config->addMethodThrowsException(name: 'throwable', exception: new RuntimeException())
        );
    }

    #[Test]
    #[TestDox('Method addGetHookedProperty() returns the configurator for chaining')]
    public function testPropertyConfigurationMethodsAreFluent(): void
    {
        $config = $this->createStubConfig(type: WithPropertyHooksInterface::class);

        $this->assertSame($config, $config->addGetHookedProperty(name: 'title', value: 'test'));
    }

    #[Test]
    #[TestDox('Method addProperty() returns the configurator for chaining')]
    public function testAddPropertyIsFluent(): void
    {
        $config = $this->createStubConfig(type: ClassWithProperty::class);

        $this->assertSame($config, $config->addProperty(name: 'extra'));
    }
}
