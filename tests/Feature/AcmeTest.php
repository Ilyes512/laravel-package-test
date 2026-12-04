<?php

declare(strict_types=1);

namespace Specsnl\Acme\Tests\Feature;

use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;

class AcmeTest extends FeatureTestCase
{
    #[DoesNotPerformAssertions]
    public function testFeatureExample(): void
    {
        self::markTestSkipped('This is just a placeholder feature test');
    }
}
