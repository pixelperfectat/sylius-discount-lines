<?php

declare(strict_types=1);

namespace PixelPerfect\SyliusDiscountLinesBundle\Model;

/** The items at their price before any discount, and the discount lines that bring it down. */
final readonly class DiscountSummary
{
    /** @param list<DiscountLine> $lines */
    public function __construct(
        public int $itemsBeforeDiscounts,
        public array $lines,
    ) {
    }

    public function totalSaved(): int
    {
        return array_sum(array_map(static fn (DiscountLine $line): int => $line->amount, $this->lines));
    }
}
