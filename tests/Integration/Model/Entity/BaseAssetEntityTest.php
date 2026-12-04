<?php

declare(strict_types=1);

namespace ContenirTest\Asset\Integration\Model\Entity;

use Contenir\Asset\AssetManager;
use Contenir\Asset\Model\AssetLinker;
use Contenir\Asset\Model\Entity\BaseAssetEntity;
use Contenir\Asset\Storage\AssetStorage;
use ContenirTest\Asset\TestAsset\Entity\Asset;
use ContenirTest\Asset\TestAsset\Image\FakeImageConverter;
use ContenirTest\Asset\Trait\AssetDatabaseTrait;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The call-to-action columns against a real (SQLite) asset table: what is
 * saved lands in its column, and what a row holds loads into the entity.
 */
#[CoversClass(BaseAssetEntity::class)]
#[Group('integration')]
final class BaseAssetEntityTest extends TestCase
{
    use AssetDatabaseTrait;

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function callToActionProvider(): array
    {
        return [
            'call-to-action text' => ['ctaText', 'cta_text', 'Shop Now'],
            'call-to-action link' => ['ctaLink', 'cta_link', '/collection'],
        ];
    }

    #[Test]
    public function loadsAnAssetWithoutCallToActionAsNull(): void
    {
        $asset = $this->em->getRepository(Asset::class)->find(1);

        static::assertSame([null, null], [$asset?->ctaText, $asset?->ctaLink]);
    }

    #[Test]
    public function loadsCallToActionColumnsIntoTheEntity(): void
    {
        $this->pdo->exec(
            "INSERT INTO asset (asset_id, type, cta_text, cta_link) VALUES (2, 'image', 'Browse our collections', '/collection')",
        );

        $asset = $this->em->getRepository(Asset::class)->find(2);

        static::assertSame(['Browse our collections', '/collection'], [$asset?->ctaText, $asset?->ctaLink]);
    }

    #[DataProvider('callToActionProvider')]
    #[Test]
    public function savesCallToActionPropertyInItsColumn(string $property, string $column, string $value): void
    {
        $manager = new AssetManager(
            $this->em,
            Asset::class,
            new AssetStorage('/nonexistent', '/asset/user', new FakeImageConverter()),
            new AssetLinker($this->metadata),
        );
        $asset = $manager->findOneById(1);
        static::assertNotNull($asset);

        $manager->updateAsset($asset, values: [$property => $value]);

        static::assertSame([[$column => $value]], $this->rows("SELECT {$column} FROM asset WHERE asset_id = 1"));
    }

    protected function setUp(): void
    {
        $this->setUpAssetDatabase(
            "INSERT INTO asset (asset_id, type, title, path) VALUES (1, 'image', 'slide', '/slide.jpg')",
        );
    }
}
