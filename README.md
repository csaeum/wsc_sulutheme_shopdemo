# WSC_SuluTheme_ShopDemo

Demo-Theme für Sulu mit Tailwind: Kopf mit Hilfsleiste, Hauptnavigation, Suche, Mini-Warenkorb und Länder-Switcher,
ein Fuss mit Spalten, dazu Farben und Schrift. Es kleidet die Seiten von `wsc/sulu-sylius-headless-bundle` ein und
zeigt, wie ein Projekt-Theme an dieses Bundle anschliesst.

Lizenz: AGPL-3.0-or-later. Baut auf `itech-world/sulu-tailwind-theme-bundle` (MIT) auf.

## Einbinden

1. Paket installieren und das Bundle in `config/bundles.php` eintragen.
2. `templates/base.html.twig` des Projekts auf eine Zeile bringen:

   ```twig
   {% extends '@WSCSuluShopDemoTheme/base.html.twig' %}
   ```

3. In `assets/styles/app.css` das Stylesheet des Themes **nach** der Theme-Bridge einbinden und die Vorlagen des
   Shop-Bundles in den Tailwind-Scan aufnehmen, sonst fehlen deren Klassen im Build:

   ```css
   @import "tailwindcss";
   @import "@itech-world/sulu-tailwind-theme-bundle/styles/tailwind-theme-bridge.css";
   @import "@itech-world/sulu-tailwind-theme-bundle/styles/app.css";
   @import "../../vendor/wsc/sulu-shop-demo-theme/assets/shop-demo.css";
   @source "../../vendor/wsc/sulu-sylius-headless-bundle/templates";
   ```

4. Assets bauen (`npm run build`).

Die Farben und Schrift in `assets/shop-demo.css` gelten sofort. Ein im Admin des Tailwind-Bundles gepflegtes Theme
überschreibt sie zur Laufzeit; die Klassen bleiben dieselben.

## Anpassen

Kopf, Fuss und Basis lassen sich im Projekt überschreiben, mit gleichem Pfad unter
`templates/bundles/WSCSuluShopDemoThemeBundle/`.
