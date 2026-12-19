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

It covers unit and item promotions, order promotions and shipping promotions (free shipping).
Catalog promotions change the price of the product and have no adjustment, so they are not listed.

## Install

```
composer require pixelperfectat/sylius-discount-lines
```

Needs PHP 8.6 or later and Sylius 2.1 or later. Symfony Flex registers the bundle. Without Flex,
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

`pp_discount_summary(order)` returns a `DiscountSummary` with `itemsBeforeDiscounts` (minor units),
`lines` (each with `label`, `amount`, `kind` and `couponCode`) and `totalSaved()`.

With the Sylius Twig hooks, point the cart's and the checkout's `discount` hook at a template that
includes `lines.html.twig`, and the `items_total` hook at one that prints `itemsBeforeDiscounts`.
Sylius' own `items_total` is the price after the unit discounts, which is why the lines would not
add up without that second change.

The markup uses Bootstrap 5 classes plus these hooks for your own CSS: `.pp-dl`, `.pp-dl-line`,
`.pp-dl-line--items`, `--order`, `--shipping`, `.pp-dl-label`, `.pp-dl-chip`, `.pp-dl-amount` and
`.pp-dl-save`. The only translated text is "You save" (domain `pp_discount_lines`, English and
German).

## How it reads the order

Sylius shares an order discount out over every unit and stores the promotion's name as the label of
each adjustment. The reader adds the amounts up by label. The coupon code is not on the adjustment,
so it is put on the line whose label is the name of the promotion that owns the order's coupon.
Two promotions with the same name are shown as one line.

## Develop

```
composer install
vendor/bin/phpunit --testsuite unit
```

`composer check` also runs the maintainers' code style and architecture rules from private
packages, so it works only for them.

MIT license.
