<?php

/*
 * This file is part of WSC_SuluTheme_ShopDemo.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

declare(strict_types=1);

namespace WSC\SuluShopDemoTheme\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;
use WSC\SuluShopDemoTheme\WSCSuluShopDemoThemeBundle;

/**
 * Das Theme besteht aus Dateien; geprüft wird, dass sie da sind und dass Vorlagen keine festen Farben tragen.
 */
#[CoversNothing]
final class ThemeFilesTest extends TestCase
{
    private const ROOT = __DIR__ . '/..';

    public function testTheBundleNameMatchesTheTwigNamespaceOfTheTemplates(): void
    {
        self::assertSame('WSCSuluShopDemoThemeBundle', (new WSCSuluShopDemoThemeBundle())->getName());
        self::assertFileExists(self::ROOT . '/templates/base.html.twig');
        self::assertFileExists(self::ROOT . '/templates/partials/_header.html.twig');
        self::assertFileExists(self::ROOT . '/templates/partials/_footer.html.twig');
        self::assertFileExists(self::ROOT . '/assets/shop-demo.css');
    }

    public function testTemplatesUseThemeTokensNotFixedColors(): void
    {
        foreach (['base.html.twig', 'partials/_header.html.twig', 'partials/_footer.html.twig'] as $file) {
            $content = (string) file_get_contents(self::ROOT . '/templates/' . $file);

            self::assertSame(0, preg_match('/#[0-9a-fA-F]{3,8}\b(?![^<]*\}\})/', (string) preg_replace('/\{#.*?#\}/s', '', $content)), $file . ' enthält eine feste Farbe.');
        }
    }

    public function testTheStylesheetDefinesBothBrandPalettes(): void
    {
        $css = (string) file_get_contents(self::ROOT . '/assets/shop-demo.css');

        foreach (['primary', 'secondary'] as $role) {
            foreach ([50, 500, 950] as $shade) {
                self::assertStringContainsString(sprintf('--color-%s-%d:', $role, $shade), $css);
            }
        }
    }
}
