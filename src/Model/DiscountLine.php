<?php

declare(strict_types=1);

namespace PixelPerfect\SyliusDiscountLinesBundle\Model;

/** One promotion's share of the discount: what the buyer saves, in minor units, more than zero. */
final readonly class DiscountLine
{
    public function __construct(
        public string $label,
        public int $amount,
        public DiscountKind $kind,
        public ?string $couponCode = null,
    ) {
    }
}
