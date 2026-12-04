# Configuration

All options live under the `asset` key. Defaults come from
`ConfigProvider::getAssetDefaults()`, which `Module::getConfig()` also
returns for laminas-mvc.

```php
return [
    'asset' => [
        // Required for AssetManager: your entity class extending BaseAssetEntity.
        'entity'            => App\Entity\Asset::class,

        // Service the asset() view helper reads from.
        'asset_manager'     => Contenir\Asset\AssetManager::class,

        // Web root on disk, and the public directory uploads go under.
        'public_path'       => './public',
        'storage_directory' => '/asset/user',

        // ImageMagick binary for derivatives ("-lg" and "-sm" JPEGs); null disables them.
        'convert'           => 'convert',

        // Optional PSR-3 logger service name.
        'logger'            => null,

        // Host for assetUrl(); null uses the current request's host.
        'cdn'               => ['host' => 'cdn.example.com'],

        // Binary for the deprecated legacy resizer; null disables it.
        'srcset'            => ['helper' => '/usr/local/bin/convert'],
    ],

    // Named size sets for the assetSizes() and assetSrcSet() helpers.
    'view_helper_config' => [
        'assetsizes'  => ['sizes' => ['card' => [768 => 100, 'default' => 600]]],
        'assetsrcset' => ['sizes' => ['card' => [480 => '480x', 960 => '960x']]],
    ],
];
```

`AssetManager` also needs contenir-db-model's `EntityManager` and
`MetadataFactoryInterface` services. contenir-db-model's module registers
both.

Misconfiguration fails at construction with
`Contenir\Asset\Exception\RuntimeException` (a missing `asset.entity`, or a
service of the wrong type) or `InvalidArgumentException` (an `entity` that
doesn't extend `BaseAssetEntity`).

## Asset table

`BaseAssetEntity` maps these columns, so your table must have them. Add
your own columns, typically foreign keys such as `entry_id`, on your
subclass.

| Column | Property | Type |
| --- | --- | --- |
| `asset_id` | `assetId` | integer primary key, auto-increment |
| `type` | `type` | varchar, not null |
| `user_id` | `userId` | integer, nullable |
| `title` | `title` | varchar, nullable |
| `path` | `path` | varchar, nullable |
| `mime_type` | `mimeType` | varchar, nullable |
| `active` | `active` | varchar, nullable |
| `image_lg` | `imageLg` | varchar, nullable |
| `thumbnail` | `thumbnail` | varchar, nullable |
| `sequence` | `sequence` | integer, not null, default 0 |
| `cta_text` | `ctaText` | varchar, nullable |
| `cta_link` | `ctaLink` | varchar, nullable |

MySQL example:

```sql
CREATE TABLE asset (
    asset_id  INT AUTO_INCREMENT PRIMARY KEY,
    type      VARCHAR(32)  NOT NULL,
    user_id   INT          NULL,
    title     VARCHAR(255) NULL,
    path      VARCHAR(255) NULL,
    mime_type VARCHAR(100) NULL,
    active    VARCHAR(16)  NULL,
    image_lg  VARCHAR(255) NULL,
    thumbnail VARCHAR(255) NULL,
    sequence  INT          NOT NULL DEFAULT 0,
    cta_text  VARCHAR(255) NULL,
    cta_link  VARCHAR(255) NULL,
    entry_id  INT          NULL
);
```

## Call to action

`ctaText` and `ctaLink` give an asset a call to action, such as a
carousel slide's "Shop Now" leading to `/collection`. Both are optional.
The link is stored as entered: a full URL or a path on the site. Nothing
validates or resolves it, so escape both when you print them:

```php
<?php if (null !== $slide->ctaText && null !== $slide->ctaLink): ?>
    <a href="<?= $this->escapeHtmlAttr($slide->ctaLink) ?>"><?= $this->escapeHtml($slide->ctaText) ?></a>
<?php endif ?>
```

In the Contenir CMS, an asset field shows the columns when its
`<details>` lists them. `<details>` sits beside the field's `<lookup>`,
and is keyed by column name. Editors then fill them in the file browser's
details panel and on the asset's own screen:

```xml
<slides>
    <label>Slides</label>
    <type>multiImageLookup</type>
    <details>
        <cta_text>
            <label>Call to action</label>
            <description>The button text, such as "Shop Now".</description>
        </cta_text>
        <cta_link>
            <label>Call to action link</label>
            <description>A full URL, or a path on this site such as /collection.</description>
        </cta_link>
    </details>
    <title>title</title>
    <preview>path</preview>
    <lookup>
        <table>asset</table>
        <!-- … the field's usual lookup … -->
    </lookup>
</slides>
```
