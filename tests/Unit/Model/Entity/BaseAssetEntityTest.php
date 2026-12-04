<?php

declare(strict_types=1);

namespace ContenirTest\Asset\Unit\Model\Entity;

use Contenir\Asset\Model\Entity\BaseAssetEntity;
use ContenirTest\Asset\TestAsset\Entity\Asset;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(BaseAssetEntity::class)]
#[Group('unit')]
final class BaseAssetEntityTest extends TestCase
{
    #[Test]
    public function newAssetHasNoCallToAction(): void
    {
        $asset = new Asset();

        static::assertSame([null, null], [$asset->ctaText, $asset->ctaLink]);
    }
}
