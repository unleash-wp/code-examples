# Skills und MCP-Server für die Arbeit mit WordPress

Stand: 27. Dezember 2026. Eine kurze Auswahl, keine vollständige Liste. Lizenz, Version und letzte Änderung stammen aus den Repositories der Anbieter. Zwei Einträge sind eigene Produkte und so gekennzeichnet.

Ein Skill ist eine Anleitung, die deine KI bei der passenden Aufgabe lädt (Kapitel 14). Ein MCP-Server gibt ihr Werkzeuge oder Daten (Kapitel 22). Beides läuft mit deinen Rechten.

## Bevor du etwas installierst

- Lies die `SKILL.md` oder die Anleitung des Servers. Der Auftrag dafür ist Beispiel [14.2](14/2.txt) für Skills und [22.4](22/4.txt) für Server.
- Installiere immer nur eines und nur für das Projekt, in dem du es brauchst.
- Suche nach bekannten Lücken und nimm die neueste Version. Beispiel [34.3](34/3.txt) hilft bei Plugins.
- Probiere es auf einer lokalen Kopie aus.

## Skills

| Name | Wofür | Grenzen | Anbieter, Lizenz, letzte Änderung |
| --- | --- | --- | --- |
| [Agent Skills for WordPress](https://github.com/WordPress/agent-skills) | Blöcke, Block-Themes, REST, WP-CLI, Leistung und mehr, jedes Thema als eigener Skill | Die Texte sind mit KI aus der Dokumentation entstanden und von Menschen aus dem WordPress-Projekt überarbeitet. Prüfe deshalb auch hier das Ergebnis. | WordPress-Projekt, GPL 2 oder später, 14.12.2026 |
| [Easy Fields Skills](https://github.com/unleash-wp/easy-fields-skills) (eigenes Produkt) | Seiten und einzelne Blöcke mit Easy Fields bauen, deren Texte und Bilder im Editor änderbar bleiben | Nur zusammen mit dem Plugin Easy Fields sinnvoll | UnleashWP, GPL 2 oder später, 26.12.2026 |
| [Superpowers](https://github.com/obra/superpowers) | feste Reihenfolge für größere Vorhaben: nachfragen, planen, mit Tests bauen, prüfen | Für kleine Änderungen viel Aufwand und viele Tokens. Eine Zusatzfunktion lädt ein Logo vom Server des Anbieters und meldet dabei die Version, das lässt sich laut Anleitung abschalten. | Jesse Vincent, MIT, 11.12.2026 |
| [Ponytail](https://github.com/DietrichGebert/ponytail) | lässt die KI vor dem Schreiben fragen, ob es den Code braucht | Kennt WordPress nicht besonders. Beispiel [23.5](23/5.txt) überträgt den Gedanken. | Dietrich Gebert, MIT, 14.12.2026 |
| [Impeccable](https://github.com/pbakaus/impeccable) | Gestaltung prüfen und überarbeiten, mit einem Prüfprogramm aus 63 Regeln | Ersetzt keine eigenen Vorlagen und keinen eigenen Blick (Kapitel 30). Es fragt beim ersten Mal, ob es Vorlagen aus dem Netz laden und anonyme Nutzungsdaten senden darf. | Paul Bakaus, Apache 2.0, 27.12.2026 |
| [Trail of Bits Skills](https://github.com/trailofbits/skills) | Sicherheit: Änderungen prüfen (`differential-review`), Funde gegenprüfen (`fp-check`), unsichere Voreinstellungen suchen (`insecure-defaults`) | Für Fachleute geschrieben, auf Englisch und nicht für WordPress gemacht. Nimm nur einzelne Pakete. | Trail of Bits, CC BY-SA 4.0, 10.12.2026 |
| [Skills von Anthropic](https://github.com/anthropics/skills) | Vorbilder für eigene Skills, zum Beispiel `skill-creator` und `frontend-design` | Laut Anbieter zur Anschauung gedacht. Die Lizenz steht in jedem Ordner einzeln. | Anthropic, je Ordner verschieden, 22.12.2026 |

## MCP-Server

| Name | Wofür | Grenzen und bekannte Probleme | Anbieter, Lizenz, Version |
| --- | --- | --- | --- |
| [MCP Adapter](https://github.com/WordPress/mcp-adapter) | verbindet deine KI mit WordPress und bietet nur an, was als Ability angemeldet ist (Kapitel 18) | Version 0.7.1 hat ein Sicherheitsproblem bei gespeicherten Sitzungen behoben, nimm also mindestens diese. Version 0.7.0 hat Schnittstellen für Erweiterungen geändert, lies vor einem Update das Änderungsprotokoll. | WordPress-Projekt, GPL 2 oder später, 0.7.4 |
| [Novamira](https://github.com/use-novamira/novamira) | gibt der KI vollen Zugriff auf WordPress, mit Freigaben und Verlauf | Führt beliebigen PHP-Code aus und verlangt einen Administrator. Der Anbieter schreibt selbst, dass die Freigaben niemanden aufhalten, der sie umgehen will. Nur auf einer lokalen Kopie, Vergleich in Kapitel 18. | Novamira, AGPL 3, 2.0.5 |
| [Playwright MCP](https://github.com/microsoft/playwright-mcp) | öffnet deine Website im Browser, klickt und prüft | Vor Version 0.0.40 konnten fremde Webseiten den Server ansprechen ([CVE-2025-9611](https://osv.dev/vulnerability/CVE-2025-9611)). Für Claude Code empfiehlt der Anbieter eher seine Befehlszeile, weil sie weniger Tokens braucht. | Microsoft, Apache 2.0, 0.0.88 |
| [Chrome DevTools MCP](https://github.com/ChromeDevTools/chrome-devtools-mcp) | Ladezeit messen, Fehler im Browser finden | Vor Version 1.1.0 waren Dateien außerhalb des Projektordners erreichbar ([CVE-2026-53766](https://advisories.gitlab.com/npm/chrome-devtools-mcp/CVE-2026-53766/)). Die KI sieht alles, was im Browser offen ist. Nutzungsdaten gehen an Google, abschalten mit `--no-usage-statistics`. | Google, BSD 3-Clause, 1.17.0 |
| [GitHub MCP Server](https://github.com/github/github-mcp-server) | Tickets, Pull Requests und Prüfungen auf GitHub lesen und bearbeiten | Fremde Texte in Tickets können Befehle an die KI enthalten. 2025 zeigte eine Firma, wie so private Daten nach außen kamen ([Bericht](https://heise.de/-10400040)). Wer ihn selbst für mehrere Personen betreibt, braucht mindestens Version 1.1.2 ([CVE-2026-48529](https://advisories.gitlab.com/golang/github.com/github/github-mcp-server/CVE-2026-48529/)). Gib nur Zugriff auf ein Repository und starte mit `--read-only`. | GitHub, MIT, 2.4.2 |
| [UnleashWP MCP](https://mcp.unleash-wp.com/) (eigenes Produkt) | aktuelles Wissen über WordPress und bekannte Sicherheitslücken | Du brauchst ein Konto. Der Server läuft bei UnleashWP, deine Anfragen gehen also dorthin. Noch nicht jeden Eintrag hat ein Mensch gegengelesen. Das WordPress-Wissen liegt auch kostenlos auf [GitHub](https://github.com/unleash-wp/mcp-knowledge). | UnleashWP |

## Vorsicht bei Plugins, die WordPress für KI öffnen

Im Plugin-Verzeichnis gibt es viele Plugins mit „MCP“ im Namen. Für mehrere davon wurden 2025 und 2026 Lücken gemeldet, über die sich Angreifer höhere Rechte verschaffen konnten, zum Beispiel für [AI Engine](https://www.wordfence.com/threat-intel/vulnerabilities/wordpress-plugins/ai-engine/ai-engine-280-283-authenticated-subscriber-insufficient-authorization-to-privilege-escalation-via-mcp) in den Versionen 2.8.0 bis 2.8.3. Sieh vor der Installation in einer Datenbank für Sicherheitslücken nach, etwa bei Wordfence oder Patchstack, und gib der KI einen Benutzer mit wenigen Rechten (Kapitel 31).

Fehlt eine Lücke in dieser Liste, heißt das nicht, dass es keine gibt.
