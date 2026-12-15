<?php

namespace App\Types;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Type;

/**
 * Outside App\Http\Controllers: only the "types" namespace ('App\\' by default) can find it.
 */
#[Type]
class TestType
{
    #[Field]
    public function getName(): string
    {
        return 'bar';
    }
}
