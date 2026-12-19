<?php

declare(strict_types=1);

// The shared Rector sets of pixelperfectat/symfony-standards: the library sets plus the Symfony,
// Twig and Doctrine sets for the installed versions. `composer rector` applies them;
// `composer check` fails while they would still change something.
return PixelPerfect\SymfonyStandards\RectorSets::config(__DIR__);
