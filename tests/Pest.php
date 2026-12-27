<?php

declare(strict_types=1);

use Atendwa\SummitTheme\Tests\TestCase;

pest()->extend(TestCase::class)->in('Unit', 'Feature');

pest()->group('feature')->in('Feature');
pest()->group('arch')->in('Arch');
pest()->group('unit')->in('Unit');
