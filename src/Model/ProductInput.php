<?php

namespace App\Model;

final class ProductInput
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly float $price,
    ) {
    }
}
