<?php

declare(strict_types=1);

namespace Laravel\Passport\Attributes\Scopes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
final readonly class RequiresScope
{
    /**
     * @param string[] $scopes
     */
    public function __construct(
        public array $scopes
    ) {
    }
}