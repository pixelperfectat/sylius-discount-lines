<?php

declare(strict_types=1);

namespace PixelPerfect\SyliusDiscountLinesBundle\Exception;

/**
 * The base of every exception this package throws, so a caller can catch all of them at once.
 * Messages never carry a secret.
 */
class SyliusDiscountLinesBundleException extends \RuntimeException
{
}
