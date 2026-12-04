<?php

declare(strict_types=1);

namespace Specsnl\Acme\Tests\Unit;

use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;

class AcmeTest extends UnitTestCase
{
    #[DoesNotPerformAssertions]
    public function testUnitExample(): void
    {
        self::markTestSkipped('This is just a placeholder unit test');
    }
}
