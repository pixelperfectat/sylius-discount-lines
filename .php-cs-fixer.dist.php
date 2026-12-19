<?php

declare(strict_types=1);

require __DIR__.'/vendor/autoload.php';

return PixelPerfect\Standards\CsFixer::config(__DIR__, ['src', 'tests', 'config']);
