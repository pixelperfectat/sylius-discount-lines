<?php

declare(strict_types=1);

namespace PixelPerfect\SyliusDiscountLinesBundle\Tests\Adapter\Twig;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PixelPerfect\SyliusDiscountLinesBundle\Adapter\Sylius\OrderDiscountReader;
use PixelPerfect\SyliusDiscountLinesBundle\Adapter\Twig\DiscountSummaryExtension;
use PixelPerfect\SyliusDiscountLinesBundle\Model\DiscountSummary;
use Sylius\Component\Core\Model\Order;
use Sylius\Component\Core\Model\OrderItem;
use Sylius\Component\Core\Model\OrderItemUnit;

#[CoversClass(DiscountSummaryExtension::class)]
final class DiscountSummaryExtensionTest extends TestCase
{
    #[Test]
    public function itOffersTheSummaryOfAnOrderAsATwigFunction(): void
    {
        $extension = new DiscountSummaryExtension(new OrderDiscountReader());
        $functions = $extension->getFunctions();

        self::assertCount(1, $functions);
        self::assertSame('pp_discount_summary', $functions[0]->getName());

        $order = new Order();
        $item = new OrderItem();
        $item->setUnitPrice(1490);
        new OrderItemUnit($item);
        $order->addItem($item);

        $callable = $functions[0]->getCallable();
        self::assertIsCallable($callable);
        $summary = $callable($order);
        self::assertInstanceOf(DiscountSummary::class, $summary);
        self::assertSame(1490, $summary->itemsBeforeDiscounts);
    }
}
