# Changelog

All notable changes to this package are in this file. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package follows
[Semantic Versioning](https://semver.org/).

## [Unreleased]

### Added
- `OrderDiscountReader`: one line per promotion from the promotion adjustments of a Sylius order
  (unit and item promotions, order promotions, shipping promotions), grouped by promotion code,
  with the coupon code on the line of the promotion that owns the coupon.
- The price of the items before discounts (`DiscountSummary::itemsBeforeDiscounts`) and the total
  saved (`DiscountSummary::totalSaved()`).
- The Twig function `pp_discount_summary(order)` and the template `@SyliusDiscountLines/lines.html.twig`
  with a "You save" line for two or more discounts. English and German text.
