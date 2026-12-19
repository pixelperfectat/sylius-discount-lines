<?php

declare(strict_types=1);

namespace PixelPerfect\SyliusDiscountLinesBundle\Tests\Template;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PixelPerfect\SyliusDiscountLinesBundle\Adapter\Sylius\OrderDiscountReader;
use PixelPerfect\SyliusDiscountLinesBundle\Adapter\Twig\DiscountSummaryExtension;
use Sylius\Component\Core\Model\Adjustment;
use Sylius\Component\Core\Model\AdjustmentInterface;
use Sylius\Component\Core\Model\Order;
use Sylius\Component\Core\Model\OrderItem;
use Sylius\Component\Core\Model\OrderItemUnit;
use Sylius\Component\Core\Model\Promotion;
use Sylius\Component\Core\Model\PromotionCoupon;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;

final class LinesTemplateTest extends TestCase
{
    #[Test]
    public function itRendersOneRowPerDiscountWithTheCouponChipAndASavedTotal(): void
    {
        $html = $this->render(self::orderWithTwoDiscounts());

        self::assertSame(2, substr_count($html, 'data-pp-dl-line'));
        self::assertStringContainsString('15% off T-shirts', $html);
        self::assertStringContainsString('-3.74', $html);
        self::assertStringContainsString('-3.98', $html);
        self::assertSame(1, substr_count($html, 'pp-dl__chip pp-dl__chip--coupon'));
        self::assertStringContainsString('SAMPLE10', $html);
        // The "You save" line (the stub filter returns the key) with both lines added up.
        self::assertStringContainsString('you_save', $html);
        self::assertStringContainsString('7.72', $html);
    }

    #[Test]
    public function itLeavesOutTheSavedTotalForASingleDiscountAndRendersNothingWithoutOne(): void
    {
        $order = new Order();
        $item = self::item($order, 1000);
        self::adjust($item, AdjustmentInterface::ORDER_PROMOTION_ADJUSTMENT, 'Ten off', -100, 'ten_off');

        $html = $this->render($order);
        self::assertSame(1, substr_count($html, 'data-pp-dl-line'));
        self::assertStringNotContainsString('data-pp-dl-save', $html);

        $empty = new Order();
        self::item($empty, 1000);
        self::assertSame('', trim($this->render($empty)));
    }

    #[Test]
    public function itRendersTheSameLinesAsTableRows(): void
    {
        $html = $this->render(self::orderWithTwoDiscounts(), '@SyliusDiscountLines/lines_table.html.twig');

        self::assertSame(2, substr_count($html, '<tr class="pp-dl__line'));
        self::assertSame(1, substr_count($html, 'data-pp-dl-save'));
        self::assertStringContainsString('SAMPLE10', $html);
        self::assertStringContainsString('7.72', $html);
    }

    #[Test]
    public function itAddsARemoveButtonOnlyToTheCouponLineWhenTheHostAsksForOne(): void
    {
        $remove = ['label' => 'Remove coupon', 'attributes' => ['data-action' => 'click->x#remove']];

        $with = $this->render(self::orderWithTwoDiscounts(), '@SyliusDiscountLines/lines.html.twig', $remove);
        self::assertSame(1, substr_count($with, 'pp-dl__remove'));
        self::assertStringContainsString('aria-label="Remove coupon"', $with);
        self::assertStringContainsString('data-action="click-&gt;x#remove"', $with);

        $table = $this->render(self::orderWithTwoDiscounts(), '@SyliusDiscountLines/lines_table.html.twig', $remove);
        self::assertSame(1, substr_count($table, 'pp-dl__remove'));

        self::assertStringNotContainsString('pp-dl__remove', $this->render(self::orderWithTwoDiscounts()));
    }

    #[Test]
    public function itRendersTheVariantsAsTheirOwnClassAndLayout(): void
    {
        $remove = ['label' => 'Remove coupon', 'attributes' => []];
        $order = self::orderWithTwoDiscounts();

        $b = $this->render($order, '@SyliusDiscountLines/lines.html.twig', $remove, 'b');
        self::assertStringContainsString('pp-dl pp-dl--b', $b);
        // In B the chip carries the promotion's name.
        self::assertStringContainsString('<span class="pp-dl__chip-text">15% off T-shirts</span>', $b);

        $c = $this->render($order, '@SyliusDiscountLines/lines.html.twig', $remove, 'c');
        self::assertStringContainsString('pp-dl pp-dl--c', $c);
        self::assertStringContainsString('pp-dl__remove--link', $c);
        self::assertSame(1, substr_count($c, '<button'));

        self::assertStringContainsString('pp-dl pp-dl--a', $this->render($order));
    }

    /** @param array<string, mixed> $extra */
    private function render(Order $order, string $template = '@SyliusDiscountLines/lines.html.twig', array $extra = [], ?string $variant = null): string
    {
        $loader = new FilesystemLoader();
        $loader->addPath(dirname(__DIR__, 2).'/templates', 'SyliusDiscountLines');
        $loader->addPath(__DIR__.'/../Fixtures/templates', 'SyliusShop');
        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addExtension(new DiscountSummaryExtension(new OrderDiscountReader()));
        $twig->addFilter(new TwigFilter('trans', static fn (string $key): string => $key));

        return $twig->render($template, ['order' => $order] + ($extra === [] ? [] : ['couponRemove' => $extra]) + (null === $variant ? [] : ['variant' => $variant]));
    }

    private static function orderWithTwoDiscounts(): Order
    {
        $order = new Order();
        $shirt = self::item($order, 2490);
        self::adjust($shirt, AdjustmentInterface::ORDER_UNIT_PROMOTION_ADJUSTMENT, '15% off T-shirts', -374, 'shirts');
        self::adjust($shirt, AdjustmentInterface::ORDER_PROMOTION_ADJUSTMENT, '10% off the order', -398, 'coupon_10');
        $promotion = new Promotion();
        $promotion->setName('10% off the order');
        $promotion->setCode('coupon_10');
        $coupon = new PromotionCoupon();
        $coupon->setCode('SAMPLE10');
        $promotion->addCoupon($coupon);
        $order->setPromotionCoupon($coupon);

        return $order;
    }

    private static function item(Order $order, int $unitPrice): OrderItem
    {
        $item = new OrderItem();
        $item->setUnitPrice($unitPrice);
        new OrderItemUnit($item);
        $order->addItem($item);

        return $item;
    }

    private static function adjust(OrderItem $item, string $type, string $label, int $amount, string $code): void
    {
        $unit = $item->getUnits()->first();
        self::assertInstanceOf(OrderItemUnit::class, $unit);
        $adjustment = new Adjustment();
        $adjustment->setType($type);
        $adjustment->setLabel($label);
        $adjustment->setAmount($amount);
        $adjustment->setOriginCode($code);
        $unit->addAdjustment($adjustment);
    }
}
