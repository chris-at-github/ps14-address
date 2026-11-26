# Ps14 Address

Erweitert `tt_address` um rechtliche Angaben und Öffnungszeiten und gibt
Adressen als Inhaltselement mit JSON-LD aus.

## Funktionen

| Bereich | Inhalt |
|---|---|
| CType `ps14_address` | Ein Datensatz aus `tt_address`; Ansichten `default`, `imprint`; FlexForm: Anzeige von Name, Beschreibung, Anschrift, Kontakt, Website, Öffnungszeiten; JSON-LD `LocalBusiness` mit Öffnungszeiten einer Art |
| `tt_address` | Zusatzbeschreibung, Link zur Karte, Geschäftsführung, USt-IdNr., Sitz, Handelsregister, Öffnungszeiten, Hinweis zu den Öffnungszeiten |
| `tx_address_openinghours` | Tage, Bezeichnung der Tage, von/bis, Art (Unterkategorie der Kategorie mit der Kennung `opening-hours-type`) |
| `AddressProcessor` | Lädt eine Adresse in der aktuellen Sprache mit Bildern (`images`) und Öffnungszeiten (`openingHours`, `openingHoursGrouped`) |
| Site Set `ps14/address` | Setting `address.provider`: Adresse des Anbieters, im Seiten-Template als `{provider}` (z. B. Footer) |
| ViewHelper | `ad:jsonLd.localBusiness` (`xmlns:ad="http://typo3.org/ns/Ps14/Address/ViewHelpers"`) |

## Installation

- `composer require ps14/ps14_address` (bringt `friendsoftypo3/tt-address`
  mit), danach `typo3 extension:setup -e ps14_address`.
- TypoScript in
  `ps14_site/Configuration/TypoScript/Extensions/Ps14Address.setup.typoscript`
  einbinden:
  `@import 'EXT:ps14_address/Configuration/TypoScript/setup.typoscript'`
- Site Set `ps14/address` in `config/sites/<site>/config.yaml` unter
  `dependencies` eintragen, `address.provider` in `settings.yaml` setzen.
- Für die Art der Öffnungszeiten eine Kategorie mit der Kennung
  `opening-hours-type` anlegen, darunter die Arten (z. B. Geschäftszeiten).
- Styles für den Block `address` liegen im Projekt (`ps14_site`).

## Anpassungen

- Templates und Partials per Key `120` überschreiben, z. B. einzelne
  Sections in `Partials/Content/Address/Item.html` oder eine Ansicht in
  `Partials/Content/Address/Layout/<Variante>.html`:

  ```typoscript
  tt_content.ps14_address.partialRootPaths.120 = EXT:ps14_site/Resources/Private/Extensions/Ps14Address/Partials/
  ```

- Ansichten einschränken bzw. ergänzen per Page-TSconfig:
  `TCEFORM.tt_content.tx_foundation_variant.types.ps14_address.removeItems`
  bzw. `addItems` (dazu ein Partial
  `Partials/Content/Address/Layout/<Variante>.html`).
