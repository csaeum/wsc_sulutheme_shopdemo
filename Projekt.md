# Projekt: WSC_SuluTheme_ShopDemo

Demo-Theme für Sulu mit Tailwind, das einen Shop mit `wsc/sulu-sylius-headless-bundle` einkleidet.
Aufbau, Farben und Schrift orientieren sich grob an einer bestehenden Shop-Seite; Bilder, Logo und
Texte sind erfunden und werden nicht übernommen.

| Punkt | Wert |
|---|---|
| Repository | `Sulu-Themes/wsc_sulutheme_shopdemo` (Self-hosted Forgejo) |
| Composer-Paket | `wsc/sulu-shop-demo-theme` |
| Bundle-Klasse | `WSCSuluShopDemoThemeBundle` |
| Namespace | `WSC\SuluShopDemoTheme` |
| Lizenz | AGPL-3.0-or-later |
| Baut auf | `itech-world/sulu-tailwind-theme-bundle` (MIT) |

## Regeln

- Nur Vorlagen und Stylesheet, **keine Logik**. Was ein Shop-Bundle kann, wird dort gelöst und hier nur gestaltet.
- Gestaltung über Tailwind-Klassen mit den Theme-Tokens (`bg-primary-500`, `text-secondary-800`, `font-heading`); keine festen Hex-Werte in Vorlagen.
- Die Werte in `assets/shop-demo.css` gelten ohne Datenbank; ein im Admin gepflegtes Theme überschreibt sie.
- Keine Verweise auf Bilder, Logos oder Texte fremder Seiten.
- Kopf und Fuss sind im Projekt überschreibbar (`templates/bundles/WSCSuluShopDemoThemeBundle/…`).
