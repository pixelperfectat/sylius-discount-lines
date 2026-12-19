<?php

declare(strict_types=1);

namespace PixelPerfect\SyliusDiscountLinesBundle\Tests\Adapter\Sylius;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PixelPerfect\SyliusDiscountLinesBundle\Adapter\Sylius\OrderDiscountReader;
use PixelPerfect\SyliusDiscountLinesBundle\Model\DiscountKind;
use PixelPerfect\SyliusDiscountLinesBundle\Model\DiscountLine;
use Sylius\Component\Core\Model\Adjustment;
use Sylius\Component\Core\Model\AdjustmentInterface;
use Sylius\Component\Core\Model\Order;
use Sylius\Component\Core\Model\OrderItem;
use Sylius\Component\Core\Model\OrderItemUnit;
use Sylius\Component\Core\Model\Promotion;
use Sylius\Component\Core\Model\PromotionCoupon;

#[CoversClass(OrderDiscountReader::class)]
final class OrderDiscountReaderTest extends TestCase
{
    /** The cart of the shop owner's screenshot: a shirt at 24.90 and a calendar at 14.90. */
    #[Test]
    public function itListsEveryDiscountOnceAndAddsThemUp(): void
    {
        $order = new Order();
        $shirt = self::item($order, 2490);
        $calendar = self::item($order, 1490);

        // 15% off the shirt, one adjustment on its unit.
        self::adjust($shirt, AdjustmentInterface::ORDER_UNIT_PROMOTION_ADJUSTMENT, 'Sample: 15% off every T-shirt', -374, 'shirts');
        // 10% off the order with a coupon, shared out over the two units (224 + 174 = 398).
        self::adjust($shirt, AdjustmentInterface::ORDER_PROMOTION_ADJUSTMENT, 'Sample: 10% off the order', -224, 'coupon_10');
        self::adjust($calendar, AdjustmentInterface::ORDER_PROMOTION_ADJUSTMENT, 'Sample: 10% off the order', -174, 'coupon_10');
        $promotion = new Promotion();
        $promotion->setName('Sample: 10% off the order');
        $promotion->setCode('coupon_10');
        $coupon = new PromotionCoupon();
        $coupon->setCode('SAMPLE10');
        $promotion->addCoupon($coupon);
        $order->setPromotionCoupon($coupon);

        $summary = new OrderDiscountReader()->read($order);

        self::assertSame(3980, $summary->itemsBeforeDiscounts);
        self::assertCount(2, $summary->lines);
        self::assertSame('Sample: 15% off every T-shirt', $summary->lines[0]->label);
        self::assertSame(374, $summary->lines[0]->amount);
        self::assertSame(DiscountKind::Items, $summary->lines[0]->kind);
        self::assertNull($summary->lines[0]->couponCode);
        self::assertSame('Sample: 10% off the order', $summary->lines[1]->label);
        self::assertSame(398, $summary->lines[1]->amount);
        self::assertSame(DiscountKind::Order, $summary->lines[1]->kind);
        self::assertSame('SAMPLE10', $summary->lines[1]->couponCode);
        self::assertSame(772, $summary->totalSaved());
    }

    #[Test]
    public function itKeepsTwoPromotionsWithTheSameNameApartAndPutsTheCouponOnTheRightOne(): void
    {
        $order = new Order();
        $item = self::item($order, 5000);
        self::adjust($item, AdjustmentInterface::ORDER_PROMOTION_ADJUSTMENT, 'Spring sale', -100, 'sale_auto');
        self::adjust($item, AdjustmentInterface::ORDER_PROMOTION_ADJUSTMENT, 'Spring sale', -250, 'sale_coupon');
        $promotion = new Promotion();
        $promotion->setName('Spring sale');
        $promotion->setCode('sale_coupon');
        $coupon = new PromotionCoupon();
        $coupon->setCode('SPRING');
        $promotion->addCoupon($coupon);
        $order->setPromotionCoupon($coupon);

        $lines = new OrderDiscountReader()->read($order)->lines;

        self::assertCount(2, $lines);
        self::assertSame([100, 250], array_map(static fn (DiscountLine $line): int => $line->amount, $lines));
        self::assertSame([null, 'SPRING'], array_map(static fn (DiscountLine $line): ?string => $line->couponCode, $lines));
    }

    #[Test]
    public function itShowsFreeShippingAsItsOwnLineAfterTheOthers(): void
    {
        $order = new Order();
        $item = self::item($order, 9000);
        $order->addAdjustment(self::adjustment(AdjustmentInterface::ORDER_SHIPPING_PROMOTION_ADJUSTMENT, 'Sample: free shipping', -2713));
        self::adjust($item, AdjustmentInterface::ORDER_PROMOTION_ADJUSTMENT, 'Sample: 5% off', -450);

        $lines = new OrderDiscountReader()->read($order)->lines;

        self::assertSame(['Sample: 5% off', 'Sample: free shipping'], array_map(static fn (DiscountLine $line): string => $line->label, $lines));
        self::assertSame(DiscountKind::Shipping, $lines[1]->kind);
        self::assertSame(2713, $lines[1]->amount);
    }

    #[Test]
    public function itReturnsNoLinesAndNothingSavedForACartWithoutDiscounts(): void
    {
        $order = new Order();
        self::item($order, 1490);

        $summary = new OrderDiscountReader()->read($order);

        self::assertSame(1490, $summary->itemsBeforeDiscounts);
        self::assertSame([], $summary->lines);
        self::assertSame(0, $summary->totalSaved());
    }

    #[Test]
    public function itIgnoresTaxAndShippingCostAdjustments(): void
    {
        $order = new Order();
        $item = self::item($order, 1000);
        self::adjust($item, AdjustmentInterface::TAX_ADJUSTMENT, 'VAT 20 %', 167);
        $order->addAdjustment(self::adjustment(AdjustmentInterface::SHIPPING_ADJUSTMENT, 'Standard shipping', 2713));

        self::assertSame([], new OrderDiscountReader()->read($order)->lines);
    }

    private static function item(Order $order, int $unitPrice): OrderItem
    {
        $item = new OrderItem();
        $item->setUnitPrice($unitPrice);
        new OrderItemUnit($item);
        $order->addItem($item);

        return $item;
    }

    private static function adjust(OrderItem $item, string $type, string $label, int $amount, ?string $code = null): void
    {
        $unit = $item->getUnits()->first();
        self::assertInstanceOf(OrderItemUnit::class, $unit);
        $unit->addAdjustment(self::adjustment($type, $label, $amount, $code));
    }

    private static function adjustment(string $type, string $label, int $amount, ?string $code = null): Adjustment
    {
        $adjustment = new Adjustment();
        $adjustment->setOriginCode($code);
        $adjustment->setType($type);
        $adjustment->setLabel($label);
        $adjustment->setAmount($amount);

        return $adjustment;
    }
}
