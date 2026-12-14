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

namespace WSC\SuluShopDemoTheme;

use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * Demo-Theme für einen Sulu-Shop (Tailwind).
 *
 * Das Bundle bringt keine eigene Logik mit, nur Vorlagen und ein Stylesheet: Kopf mit Hilfsleiste,
 * Navigation, Suche und Mini-Warenkorb, einen Fuss mit Spalten und die Farben und Schrift nach dem
 * Vorbild einer bestehenden Shop-Seite. Es baut auf dem Tailwind-Theme-Bundle von itech-world auf
 * und nutzt dessen Seitengerüst; Twig findet die Vorlagen unter `@WSCSuluShopDemoTheme`, ohne dass
 * hier etwas registriert werden muss.
 */
final class WSCSuluShopDemoThemeBundle extends AbstractBundle
{
}
