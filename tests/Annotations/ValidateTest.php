<?php

namespace TheCodingMachine\GraphQLite\Laravel\Annotations;

use BadMethodCallException;
use PHPUnit\Framework\TestCase;

class ValidateTest extends TestCase
{
    public function testStringArgument(): void
    {
        $this->assertEquals('any-rule', (new Validate('any-rule'))->getRule());
    }

    public function testNamedArgument(): void
    {
        $this->assertEquals('any-rule', (new Validate(rule: 'any-rule'))->getRule());
    }

    public function testRuleShouldNotBeEmpty(): void
    {
        $this->expectException(BadMethodCallException::class);
        new Validate('');
    }

    public function testZeroRuleIsAccepted(): void
    {
        $this->assertEquals('0', (new Validate('0'))->getRule());
    }
}
