# Glossary

One entry per domain term: what it means, the class that carries it, and the words to avoid.

### Discount line
What one promotion takes off an order, in minor units, more than zero. `Model\DiscountLine`.
_Avoid_: adjustment (that is Sylius' record; a line adds up all the adjustments of one promotion).

### Discount kind
What a discount reduces: the items (unit and item promotions) or the order. Shipping promotions are not a kind: the shipping price shows them.
`Model\DiscountKind`. The case order is the order of the lines on the page. _Avoid_: type.

### Discount summary
The items at their price before discounts, and the discount lines that bring it down.
`Model\DiscountSummary`. _Avoid_: totals.

### Items before discounts
The sum of unit price times quantity over all items. Not Sylius' `itemsSubtotal`, which already has
the unit discounts taken off. `DiscountSummary::itemsBeforeDiscounts`.

### Coupon code
The code a buyer types. It is on the order, not on the adjustment, and appears as a chip on the line
of the promotion that owns the coupon. `DiscountLine::couponCode`. _Avoid_: promotion code (that is
the promotion's own code, used to group the adjustments).
