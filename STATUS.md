# STATUS

## Aktueller Stand — 2026-12-14

**Umzug (2026-12-14):** Das Repo liegt jetzt auf der neuen Forgejo-Instanz (`Sulu-Themes/wsc_sulutheme_shopdemo`) mit frischer Historie (kein Tag, keine alten PRs, es gab keine Issues). Push-Mirror nach GitHub und Dependabot alerts richtet Christian ein. Der Stand des Themes ist unverändert (siehe unten). Release-Tags (Format `vJJJJ-MM-X`) erst nach Christians Tests.

## Stand vom 2026-11-15

**Aktives Issue:** keines; Theme wird erstmals aufgebaut.
**Erledigt diese Sitzung:** Gerüst, Basis-/Kopf-/Fuss-Vorlagen, Stylesheet mit Farben und Schrift.
**Nächster Schritt:** im Testprojekt einbinden, bauen, im Browser prüfen; Produktkachel als überschreibbares Partial im Shop-Bundle.
**Blocker / Offene Fragen:** Das Tailwind-Bundle braucht eigene Tabellen (`iw_theme_*`); im Testprojekt fehlen sie.
**Stolperfallen:** `@source` im Projekt für die Shop-Bundle-Vorlagen nicht vergessen, sonst fehlen Klassen im Build.

## Streng beachten (prüft kein Test)

- Keine Verweise auf Bilder, Logos oder Texte fremder Seiten.
- Keine festen Hex-Werte in Vorlagen, nur Theme-Tokens.
