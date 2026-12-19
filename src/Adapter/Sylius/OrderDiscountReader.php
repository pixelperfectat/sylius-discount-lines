<?php

declare(strict_types=1);

namespace PixelPerfect\SyliusDiscountLinesBundle\Adapter\Sylius;

use PixelPerfect\SyliusDiscountLinesBundle\Model\DiscountKind;
use PixelPerfect\SyliusDiscountLinesBundle\Model\DiscountLine;
use PixelPerfect\SyliusDiscountLinesBundle\Model\DiscountSummary;
use Sylius\Component\Core\Model\AdjustmentInterface;
use Sylius\Component\Core\Model\OrderInterface;

/**
 * Turns the promotion adjustments of an order into one line per promotion. Sylius shares an order
 * discount out over every unit, so the amounts of one promotion are added up by the promotion's
 * code (the adjustment's origin code; the label, which is the name, when an adjustment has none).
 * The coupon code is not on the adjustment: it is put on the line of the promotion that owns the
 * order's coupon.
 */
final class OrderDiscountReader
{
    private const array KINDS = [
        AdjustmentInterface::ORDER_UNIT_PROMOTION_ADJUSTMENT => DiscountKind::Items,
        AdjustmentInterface::ORDER_ITEM_PROMOTION_ADJUSTMENT => DiscountKind::Items,
        AdjustmentInterface::ORDER_PROMOTION_ADJUSTMENT => DiscountKind::Order,
        AdjustmentInterface::ORDER_SHIPPING_PROMOTION_ADJUSTMENT => DiscountKind::Shipping,
    ];

    public function read(OrderInterface $order): DiscountSummary
    {
        /** @var array<string, array{label: string, kind: DiscountKind, amount: int, code: ?string}> $sums */
        $sums = [];
        foreach ($order->getAdjustmentsRecursively() as $adjustment) {
            $kind = self::KINDS[$adjustment->getType() ?? ''] ?? null;
            if (null === $kind || 0 === $adjustment->getAmount()) {
                continue;
            }
            $label = (string) $adjustment->getLabel();
            $code = $adjustment->getOriginCode();
            $key = $kind->value.'|'.($code ?? 'label:'.$label);
            $sums[$key] ??= ['label' => $label, 'kind' => $kind, 'amount' => 0, 'code' => $code];
            $sums[$key]['amount'] += -$adjustment->getAmount();
        }

        $coupon = $order->getPromotionCoupon();
        $couponPromotion = $coupon?->getPromotion();
        $couponPromotionCode = $couponPromotion?->getCode();
        $couponCode = $coupon?->getCode();

        $lines = [];
        foreach ($sums as $sum) {
            $lines[] = new DiscountLine(
                $sum['label'],
                $sum['amount'],
                $sum['kind'],
                DiscountKind::Order === $sum['kind'] && self::ownsCoupon($sum['label'], $sum['code'], $couponPromotion?->getName(), $couponPromotionCode) ? $couponCode : null,
            );
        }
        usort($lines, static fn (DiscountLine $a, DiscountLine $b): int => $a->kind->value <=> $b->kind->value);

        $gross = 0;
        foreach ($order->getItems() as $item) {
            $gross += $item->getUnitPrice() * $item->getQuantity();
        }

        // Not getItemsSubtotal(): Sylius takes the unit discounts off that figure.
        return new DiscountSummary($gross, $lines);
    }

    /**
     * The promotion owns the coupon when its code is the coupon promotion's code; an adjustment
     * without an origin code (made by code outside Sylius' own) is matched by the name.
     */
    private static function ownsCoupon(string $label, ?string $code, ?string $promotionName, ?string $promotionCode): bool
    {
        if (null !== $code) {
            return null !== $promotionCode && $code === $promotionCode;
        }

        return null !== $promotionName && $label === $promotionName;
    }
}
