# 2. Group adjustments by promotion code

Date: 2026-12-19. Status: accepted.

## Context

Sylius shares an order discount out over every unit and writes one adjustment per unit. A page
needs one line per promotion. The label of an adjustment is the promotion's name, which is not
unique. Each adjustment also carries the code of its promotion (`originCode`).

## Decision

Group by the origin code; use the label only for an adjustment without one. The coupon code goes on
the line whose origin code is the code of the promotion that owns the order's coupon.

## Consequences

Two promotions with the same name stay two lines. An adjustment made by code outside Sylius' own
promotion actions, with no origin code, is grouped and matched by its name.
