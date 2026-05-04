<?php

declare(strict_types=1);

namespace Etel\PHPUnitDoubleTests\Unit\Configurator;

use Etel\PHPUnitDouble\Configurator\MockConfigurator;
use Etel\PHPUnitDouble\Helper\MockHelperTrait;
use Etel\PHPUnitDouble\TestCase;
use Etel\PHPUnitDoubleTests\Fixture\ClassWithProperty;
use Etel\PHPUnitDoubleTests\Fixture\SimpleInterface;
use Etel\PHPUnitDoubleTests\Fixture\WithPropertyHooksInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\TestDoubleSealedException;

/**
 * @internal
 */
#[CoversClass(MockConfigurator::class)]
#[CoversClass(TestCase::class)]
#[CoversTrait(MockHelperTrait::class)]
final class MockConfiguratorTest extends TestCase
{
    #[Test]
    #[TestDox('Method createMockConfig() returns MockConfigurator')]
    #[AllowMockObjectsWithoutExpectations]
    public function testCreateMockConfigReturnsConfigurator(): void
    {
        $config = $this->createMockConfig(type: SimpleInterface::class);

        /* @noinspection PhpConditionAlreadyCheckedInspection */
        /* @noinspection UnnecessaryAssertionInspection */
        $this->assertInstanceOf(MockConfigurator::class, $config);
    }

    #[Test]
    #[TestDox('Method addMethodReturns() configures a mock method to return a value')]
    public function testAddMethodReturnsValue(): void
    {
        $mock = $this->createMockConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'getValue', return: 42)
            ->getSealedMock();

        $this->assertSame(42, $mock->getValue());
    }

    #[Test]
    #[TestDox('Method addMethodReturns() configures a mock method to return null when no value is given')]
    public function testAddMethodReturnsNullByDefault(): void
    {
        $mock = $this->createMockConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'getValue')
            ->getSealedMock();

        $this->assertNull($mock->getValue());
    }

    #[Test]
    #[TestDox('Method addMethodReturns() verifies the method is called with the expected arguments')]
    public function testAddMethodReturnsWithArgumentConstraint(): void
    {
        $mock = $this->createMockConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'transform', arguments: ['input'], return: 'output')
            ->getSealedMock();

        $this->assertSame('output', $mock->transform('input'));
    }

    #[Test]
    #[TestDox('Method addMethodReturns() verifies the method is called the expected number of times')]
    public function testAddMethodReturnsWithMultipleCalls(): void
    {
        $mock = $this->createMockConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'getValue', return: 7, calls: 3)
            ->getSealedMock();

        $this->assertSame(7, $mock->getValue());
        $this->assertSame(7, $mock->getValue());
        $this->assertSame(7, $mock->getValue());
    }

    #[Test]
    #[TestDox('Method addGetHookedProperty() configures a property getter hook to return a value')]
    public function testAddGetHookedProperty(): void
    {
        $mock = $this->createMockConfig(type: WithPropertyHooksInterface::class)
            ->addGetHookedProperty(name: 'title', value: 'World')
            ->getSealedMock();

        $this->assertSame('World', $mock->title);
    }

    #[Test]
    #[TestDox('Method addSetHookedProperty() verifies a property setter hook is called with the expected value')]
    public function testAddSetHookedProperty(): void
    {
        $mock = $this->createMockConfig(type: WithPropertyHooksInterface::class)
            ->addSetHookedProperty(name: 'count', value: 5)
            ->getSealedMock();

        $mock->count = 5;
    }

    #[Test]
    #[TestDox('Method addProperty() sets a property on the mock')]
    #[AllowMockObjectsWithoutExpectations]
    public function testAddProperty(): void
    {
        $mock = $this->createMockConfig(type: ClassWithProperty::class)
            ->addProperty(name: 'extra', value: 'value')
            ->getMock();

        $this->assertSame('value', $mock->extra);
    }

    #[Test]
    #[TestDox('Method getMock() returns the underlying mock without sealing')]
    #[AllowMockObjectsWithoutExpectations]
    public function testGetMockReturnsMockObject(): void
    {
        $mock = $this->createMockConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'getValue', return: 1)
            ->getMock();

        $mock->getValue();

        $this->assertInstanceOf(MockObject::class, $mock);

        $mock->method('transform');
    }

    #[Test]
    #[TestDox('Method getSealedMock() seals the last stubber and returns the mock')]
    #[AllowMockObjectsWithoutExpectations]
    public function testGetSealedMockReturnsMockObject(): void
    {
        $mock = $this->createMockConfig(type: SimpleInterface::class)
            ->addMethodReturns(name: 'getValue', return: 1)
            ->getSealedMock();

        $mock->getValue();

        $this->assertInstanceOf(MockObject::class, $mock);

        $this->expectException(TestDoubleSealedException::class);

        $mock->method('transform');
    }

    #[Test]
    #[TestDox('Method configuration methods return the configurator for chaining')]
    public function testMethodConfigurationMethodsAreFluent(): void
    {
        $config = $this->createMockConfig(type: SimpleInterface::class);

        $this->assertSame($config, $config->addMethodReturns(name: 'getValue', calls: 0));
    }

    #[Test]
    #[TestDox('Property hook configuration methods return the configurator for chaining')]
    public function testPropertyHookConfigurationMethodsAreFluent(): void
    {
        $config = $this->createMockConfig(type: WithPropertyHooksInterface::class);

        $this->assertSame($config, $config->addGetHookedProperty(name: 'title', value: 'test', calls: 0));
        $this->assertSame($config, $config->addSetHookedProperty(name: 'count', value: 0, calls: 0));
    }

    #[Test]
    #[TestDox('Method addProperty() returns the configurator for chaining')]
    #[AllowMockObjectsWithoutExpectations]
    public function testAddPropertyIsFluent(): void
    {
        $config = $this->createMockConfig(type: ClassWithProperty::class);

        $this->assertSame($config, $config->addProperty(name: 'extra'));
    }
}
