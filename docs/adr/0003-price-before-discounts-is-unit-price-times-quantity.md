# 3. The price before discounts is unit price times quantity

Date: 2026-12-19. Status: accepted.

## Context

A page that lists every discount must start from a figure the lines subtract from. Sylius'
`Order::getItemsSubtotal()` already has the unit discounts taken off, so "items total" minus the
lines would take the unit discount off twice.

## Decision

`DiscountSummary::itemsBeforeDiscounts` is the sum of unit price times quantity over the items. A
catalog promotion lowers the unit price itself, so it is not in the lines: it stays visible as the
struck-out price of the item.

## Consequences

Items total minus the lines is the order total before shipping and tax. The host page must print
`itemsBeforeDiscounts` instead of Sylius' items total, or the figures do not add up.
