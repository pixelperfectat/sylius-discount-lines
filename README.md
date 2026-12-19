# pixelperfectat/sylius-discount-lines

One line per discount in the Sylius cart and checkout totals.

Sylius adds every discount of an order into one "Discount" line. A buyer who has a coupon and a
sale on one product cannot see which saving is which, and the price of an item with a unit
discount no longer adds up to the totals. This bundle lists each promotion on its own line, shows
the coupon code as a chip on the promotion that owns it, shows the items at their price before the
discounts, and adds a "You save" line when there is more than one discount.

```
Items total:                         €39.80
15% off every T-shirt               -€3.74
10% off the order  [SAMPLE10]       -€3.98
You save                             €7.72
```

It covers unit and item promotions and order promotions. Shipping promotions (free shipping) are not listed: the shipping price shows them, struck out or as a lower figure, and a line would count the saving twice. Catalog promotions change the price of the product and have no adjustment, so they are not listed either.

## Install

```
composer require pixelperfectat/sylius-discount-lines
```

Needs PHP 8.6 or later and Sylius 2.3 or later (tested with 2.3.3). Symfony Flex registers the bundle. Without Flex,
add `PixelPerfect\SyliusDiscountLinesBundle\SyliusDiscountLinesBundle::class => ['all' => true]` to
`config/bundles.php`.

## Use

The bundle gives you a Twig function and a template. It does not change your pages by itself: you
choose where the lines go.

```twig
{# the items at their price before the discounts #}
{{ pp_discount_summary(order).itemsBeforeDiscounts }}

{# one line per promotion, and "You save" #}
{% include '@SyliusDiscountLines/lines.html.twig' with { order: order } only %}
```

`@SyliusDiscountLines/lines_table.html.twig` renders the same lines as table rows (a label cell and an amount cell), for a table of totals.

Pass `couponRemove: { label: 'Remove coupon', attributes: { 'data-action': '...' } }` to either template to put a remove button (`.pp-dl-remove`, a Bootstrap close button) after the coupon chip. The attributes are yours; the bundle knows nothing of your cart component.

`pp_discount_summary(order)` returns a `DiscountSummary` with `itemsBeforeDiscounts` (minor units),
`lines` (each with `label`, `amount`, `kind` and `couponCode`) and `totalSaved()`.

With the Sylius Twig hooks, point the cart's and the checkout's `discount` hook at a template that
includes `lines.html.twig`, and the `items_total` hook at one that prints `itemsBeforeDiscounts`.
Sylius' own `items_total` is the price after the unit discounts, which is why the lines would not
add up without that second change.

The markup uses Bootstrap 5 classes plus these hooks for your own CSS: `.pp-dl`, `.pp-dl-line`,
`.pp-dl-line--items`, `--order`, `.pp-dl-label`, `.pp-dl-chip`, `.pp-dl-amount` and
`.pp-dl-save`. The only translated text is "You save" (domain `pp_discount_lines`, English and
German).

## How it reads the order

Sylius shares an order discount out over every unit. Every adjustment carries the code of its
promotion (the origin code), so the reader adds the amounts up by that code: two promotions with
the same name stay two lines. The label of the line is the promotion's name. The coupon code is
not on the adjustment, so it goes on the line of the promotion that owns the order's coupon.

The price before discounts is the unit price times the quantity of every item. Sylius' own
`itemsSubtotal` is not used, because it already has the unit discounts taken off.

## Develop

```
composer install
vendor/bin/phpunit --testsuite unit
```

`composer check` also runs the maintainers' code style and architecture rules from private
packages, so it works only for them.

MIT license.
