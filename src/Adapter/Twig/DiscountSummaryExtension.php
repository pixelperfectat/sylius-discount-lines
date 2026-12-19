<?php

declare(strict_types=1);

namespace PixelPerfect\SyliusDiscountLinesBundle\Adapter\Twig;

use PixelPerfect\SyliusDiscountLinesBundle\Adapter\Sylius\OrderDiscountReader;
use PixelPerfect\SyliusDiscountLinesBundle\Model\DiscountSummary;
use Sylius\Component\Core\Model\OrderInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/** pp_discount_summary(order): the items before discounts and one line per promotion. */
final class DiscountSummaryExtension extends AbstractExtension
{
    public function __construct(private readonly OrderDiscountReader $reader)
    {
    }

    /** @return list<TwigFunction> */
    public function getFunctions(): array
    {
        return [new TwigFunction('pp_discount_summary', $this->summary(...))];
    }

    private function summary(OrderInterface $order): DiscountSummary
    {
        return $this->reader->read($order);
    }
}
