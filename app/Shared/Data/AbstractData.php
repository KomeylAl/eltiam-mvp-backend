<?php

namespace App\Shared\Data;

abstract readonly class AbstractData
{
    /**
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;

    /**
     * @param  array<string, mixed>  $attributes
     */
    abstract public static function fromArray(array $attributes): static;
}
