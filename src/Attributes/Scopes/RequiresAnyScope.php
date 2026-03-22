<?php

namespace Laravel\Passport\Attributes\Scopes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
final readonly class RequiresAnyScope
{
    /**
     * @param string[] $scopes
     */
    public function __construct(
        public array $scopes
    ) {
    }
}