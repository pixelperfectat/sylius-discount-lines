# pixelperfectat/sylius-discount-lines

One line per discount in the Sylius cart and checkout totals

## Standards

The standards packages are private. A contributor without access runs the tests only (`vendor/bin/phpunit --testsuite unit`); GitHub Actions does the same. The maintainers' `composer check` needs them.

This package follows `pixelperfectat/php-standards`. Read its README in
`vendor/pixelperfectat/php-standards/README.md` before you change the layout, add a class or add a
dependency. `composer check` runs every gate: composer rules, lint, code style, PHPStan with the
architecture rules, unit tests. CI runs the same command. Do not commit when it fails.

Commit subjects start with Add, Fix, Change, Remove, Deprecate or Secure, have no period and name
no AI tool. Activate the hooks once: `vendor/bin/captainhook install -f -c vendor/pixelperfectat/php-standards/captainhook.json`.

## Decisions specific to this package

- Group the promotion adjustments by promotion code, not by name: `docs/adr/0002-group-adjustments-by-promotion-code.md`.
- The price before discounts is unit price times quantity, not Sylius' `itemsSubtotal`: `docs/adr/0003-price-before-discounts-is-unit-price-times-quantity.md`.

## Vocabulary

`GLOSSARY.md`. Use its terms in class names, method names and tests.
