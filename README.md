[![CI Status](https://github.com/etel-soft/phpunit-double/workflows/CI/badge.svg)](https://github.com/etel-soft/phpunit-double/actions)
[![codecov](https://codecov.io/gh/etel-soft/phpunit-double/graph/badge.svg?token=2AAYH72EKG)](https://codecov.io/gh/etel-soft/phpunit-double)
[![Latest Stable Version](http://poser.pugx.org/etel/phpunit-double/v)](https://packagist.org/packages/etel/phpunit-double)
[![License](http://poser.pugx.org/etel/phpunit-double/license)](https://packagist.org/packages/etel/phpunit-double)
[![PHP Version Require](http://poser.pugx.org/etel/phpunit-double/require/php)](https://packagist.org/packages/etel/phpunit-double)

# Configurators for PHPUnit test doubles

Provides double configurators with fluent interface support.

In active development, so API can change.
Part of the methods (mostly for Mock) are missed and will be added in near future.

## Usage example

Before:

```php
$anotherStub = $this->createStub(AnotherInterface::class);

$anotherStub->method('handle')->willReturnCallback($callback)->seal();

$stub = $this->createStub(SomeInterface::class);

$stub->method('steps')->willReturn(5);
$stub->method('next')->willReturn($anotherStub)->seal();
```
After:

```php
$stub = $this->createStubConfig(type: SomeInterface::class)
    ->addMethodReturns(name: 'steps', return: 5)
    ->addMethodReturns(
        name: 'next',
        return: $this->createStubConfig(type: AnotherInterface::class)
            ->addMethodReturnsCallback(name: 'handle', callback: $callback)
            ->getSealedStub()
    )
    ->getSealedStub();
```
