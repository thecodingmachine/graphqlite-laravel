<?php

declare(strict_types=1);

namespace TheCodingMachine\GraphQLite\Laravel\Annotations;

use Attribute;
use BadMethodCallException;
use TheCodingMachine\GraphQLite\Annotations\ParameterAnnotationInterface;

/**
 * Use this attribute to validate a parameter for a query or mutation.
 * For instance: #[Validate("email")]
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
class Validate implements ParameterAnnotationInterface
{
    public function __construct(private string $rule)
    {
        if ($rule === '') {
            throw new BadMethodCallException('The #[Validate] attribute must be passed a rule. For instance: #[Validate("email")]');
        }
    }

    /**
     * Only used by GraphQLite for annotations placed on a method, which #[Validate] cannot be.
     */
    public function getTarget(): string
    {
        throw new BadMethodCallException('The #[Validate] attribute must be placed on a parameter.');
    }

    public function getRule(): string
    {
        return $this->rule;
    }
}
