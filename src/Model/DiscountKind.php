<?php

declare(strict_types=1);

namespace PixelPerfect\SyliusDiscountLinesBundle\Model;

/** What a discount reduces. The case order is the order of the lines on the page. */
enum DiscountKind: int
{
    /** On the items: a unit or item promotion, seen in the price of the item too. */
    case Items = 1;
    /** On the order as a whole, with or without a coupon. */
    case Order = 2;
    /** On the shipping cost, for example free shipping. */
    case Shipping = 3;
}
