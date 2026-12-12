# Timeminator Community v1.0.2

**Release-Datum:** 2026-12-12

Patch-Release. Die Oberfläche spricht jetzt vier Sprachen: Deutsch, Englisch,
Polnisch und Russisch.

## Neu: Polnisch und Russisch

Die gesamte Benutzeroberfläche ist ab 1.0.2 zusätzlich auf **Polnisch** und
**Russisch** verfügbar. Beide Sprachkataloge decken jeden Schlüssel der
deutschen Basis ab; fehlt einmal eine Übersetzung, fällt die Anzeige weiterhin
auf das deutsche Original zurück.

Die Sprachwahl funktioniert wie gewohnt:

- der Umschalter auf der Login- und Installer-Seite,
- die persönliche Sprachwahl im Benutzermenü,
- der Parameter `?lang=pl` bzw. `?lang=ru` in der URL,
- der `Accept-Language`-Header des Browsers.

Datum, Zahlen und Währung werden noch nicht lokalisiert – das bleibt einem
späteren Release vorbehalten.

> **Hinweis:** Die Übersetzungen wurden maschinell aus dem Deutschen erstellt
> und sind noch nicht muttersprachlich geprüft. Rückmeldungen zu Formulierungen
> sind willkommen.

## Behoben: echte Umlaute im Deutschen

Die deutsche Basis war auf ASCII-Umschrift zurückgefallen (`Loeschen`,
`Zurueck`, `gueltig`, `Oeffne` …). 292 Texte tragen wieder korrekte Umlaute
`ä`/`ö`/`ü`/`ß` — in Beschriftungen, Meldungen und im Passwort-Reset-Mailtext.

## Update

- **Docker:** ein neues Image-Tag ziehen und den Container neu erstellen –
  Datenbank, Einstellungen und `config.php` bleiben im Volume `tm_data`
  erhalten.

  ```
  docker pull freshnfunky/timeminator-community:latest
  ```

- **Shared Hosting / PHP:** Die Update-Funktion unter *Administration → System*
  ersetzt die Anwendungsdateien und lässt `config.php` und `data/` unangetastet.

Quellcode & Releases: https://github.com/freshNfunky/Timeminator-Community
Website: https://timeminator.com
Lizenz: MIT (Community Edition)
