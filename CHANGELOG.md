# Changelog

All notable changes to this package are in this file. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package follows
[Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.1.0] - 2026-12-20

### Changed
- The lines use BEM classes (`pp-dl__line`, `pp-dl__chip`, `pp-dl__remove`) and no Bootstrap classes; the look is in `public/css/discount-lines.css`, set by `--pp-dl-*` custom properties.

### Added
- Layout variants `a` (default), `b`, `c`, `d` through the `variant` option of `lines.html.twig`.
- Icons for automatic promotions and coupons; the remove button is a cross on the chip (a link in variant `c`).
- The `you_saved` text for a compact "You saved" line.

### Added (first version)
- `OrderDiscountReader`: one line per promotion from the promotion adjustments of a Sylius order
  (unit and item promotions, order promotions; shipping promotions are left to the shipping price), grouped by promotion code,
  with the coupon code on the line of the promotion that owns the coupon.
- The price of the items before discounts (`DiscountSummary::itemsBeforeDiscounts`) and the total
  saved (`DiscountSummary::totalSaved()`).
- The Twig function `pp_discount_summary(order)` and the template `@SyliusDiscountLines/lines.html.twig`
  with a "You save" line for two or more discounts, and `lines_table.html.twig` with the same lines as table rows. Both take an optional
  `couponRemove` (label and attributes) for a remove button after the coupon chip. English and German text.
