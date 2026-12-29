# Checkliste für Websites, die mit KI entstehen

Die wichtigsten Punkte aus dem Buch, in der Reihenfolge der Arbeit. Die Zahl nennt das Kapitel, in dem der Punkt erklärt ist. Für eine Änderung am Code gibt es die längere [Checkliste für das Code Review](29/review.md).

## Vor dem ersten Auftrag

- [ ] Ich habe eine Kopie der Website, in der die KI arbeiten kann. (1)
- [ ] Ich komme an die Dateien, auch wenn die Website ausfällt. (1)
- [ ] Es gibt ein aktuelles Backup von Datenbank, `wp-content`, `wp-config.php` und `.htaccess`. (37)
- [ ] Ich habe es auf einer Kopie zurückgespielt und das Ergebnis verglichen. (37)
- [ ] Eine Fassung liegt an einem anderen Ort als die Website. (37)
- [ ] Claude Code öffnet nur den Ordner, an dem ich arbeite. (19)
- [ ] Im Hauptordner des Themes liegt genau eine gepflegte Anleitung. (13)
- [ ] Ich weiß bei jeder wichtigen Regel, ob sie nur beschrieben ist oder technisch durchgesetzt wird. (3)
- [ ] Alle Farben, Schriftgrößen und Abstände stehen in `theme.json`. (7)

## Zugang und Zugangsdaten

- [ ] Die KI hat einen eigenen Benutzer und benutzt nie meinen. (31)
- [ ] Veröffentlichen, Löschen und `unfiltered_html` sind nicht dabei. (31)
- [ ] Ich weiß, mit welchem Befehl ich den Zugang lösche, und tue es nach der Aufgabe. (31)
- [ ] Im Projektordner liegen keine Backups, Datenbanken oder Schlüssel. (33)
- [ ] Die Sperrliste steht in `.claude/settings.json`, und ich habe sie ausprobiert. (33)
- [ ] Test und Live haben verschiedene Zugänge. (33)
- [ ] Nicht mehr benötigte Server und Anwendungspasswörter sind gelöscht. (22)
- [ ] Eine KI, die fremde Texte liest, kann nichts veröffentlichen und nichts Veröffentlichtes ändern. (32)

## Planen und bauen

- [ ] Das Briefing nennt Angebot, Zielgruppe, Ton, Seiten und alles, was fehlt. (45)
- [ ] Mein Auftrag nennt die Dateien und woran wir das Ende erkennen. (20)
- [ ] Vor einem neuen Block wurde geprüft, ob es schon einen passenden gibt. (9)
- [ ] Hilfetexte nennen Länge, Form oder ein Beispiel. (10)
- [ ] Der Plan nennt nur Blöcke, die es gibt. (15)
- [ ] Alle Vermerke `[FEHLT: ...]` sind geklärt, bevor der Entwurf entsteht. (15)
- [ ] Neue Seiten entstehen als Entwurf. Auf der Live-Seite erzwingt das die Rolle aus Kapitel 31. (18)
- [ ] Ich habe die erste Unterseite geprüft, bevor die nächsten entstanden sind. (45)

## Skills, MCP-Server und Plugins

- [ ] Ich habe jede fremde `SKILL.md` gelesen, bevor sie ins Projekt kam. (14)
- [ ] Ich habe nur Skills aktiv, die ich in den letzten Wochen gebraucht habe. (16)
- [ ] Jeder angeschlossene Server hat einen Zweck, den ich in einem Satz nennen kann. (22)
- [ ] Ich habe geprüft, ob WordPress oder das Theme die Funktion schon hat. (34)
- [ ] Der Slug existiert, und das Plugin stammt vom erwarteten Anbieter. (34)
- [ ] Ich habe nach bekannten Lücken gesucht und die Versionen verglichen. (34)

## Code prüfen

- [ ] Jeder Wert von außen läuft durch eine passende Funktion zum Säubern. (24)
- [ ] Jeder Wert wird direkt bei der Ausgabe escaped. (24)
- [ ] Vor jedem Speichern, Löschen und Anzeigen privater Daten steht `current_user_can()`. (24)
- [ ] Jedes Formular, das etwas ändert, prüft eine Nonce. (24)
- [ ] Zu jeder neuen Funktion und jedem Hook kenne ich die Fundstelle. (23)
- [ ] Ich habe als Besucher, als Abonnent und mit den richtigen Rechten getestet. (23)
- [ ] SVG wird bei jedem Weg in die Mediathek gereinigt, auch beim Import. (35)
- [ ] `composer lint` endet mit 0. (27)
- [ ] Die Prüfung läuft in einer neuen Sitzung. (25)

## Seiten ansehen

- [ ] Jede geänderte Seite war einmal im Editor offen und zeigt keine Meldung über ungültigen Inhalt. (2)
- [ ] Ich habe den Block im Editor gefüllt, geleert und jeweils auf der Seite angesehen. (9)
- [ ] Ich habe jede Seite im Browser gesehen, am Rechner und am Telefon. (45)
- [ ] Jede Seite hat genau eine Hauptüberschrift und keinen Beispieltext. (45)
- [ ] Der Text passt nur zu dieser Firma. (30)
- [ ] Jede Zahl, jeder Preis und jeder Name ist bestätigt. (30)
- [ ] Impressum und Datenschutz sind geprüft und freigegeben, beim Kunden schriftlich. (30)
- [ ] Ich habe die Website einmal nur mit der Tastatur bedient und das Formular mit einem Vorleseprogramm ausgefüllt. (48)
- [ ] Alternativtexte beschreiben das Bild, und Schmuckbilder haben einen leeren. (48)
- [ ] Ich habe am gebremsten Telefon gemessen und Datum, Seite und Werkzeug notiert. (49)
- [ ] Jede wichtige Seite hat einen eigenen Titel und eine eigene Beschreibung. (49)

## Livegang

- [ ] Auf der Kopie sind E-Mails gesperrt und andere Dienste auf Testzugänge gestellt. (47)
- [ ] Jede alte Adresse führt mit höchstens einer Weiterleitung zum richtigen Inhalt oder fehlt mit Absicht. (46)
- [ ] Direkt vor dem Livegang habe ich ein Backup der Live-Seite gemacht. (47)
- [ ] Nach dem Livegang ist meine Testanfrage im Postfach angekommen, Menü und Anmeldung gehen. (47)

## Danach

- [ ] Updates laufen zuerst in der Testumgebung, außer den automatischen für kleine Versionen von WordPress. (34)
- [ ] Theme und eigene Plugins liegen in Git, mit einem Commit je Änderung. (36)
- [ ] Die Reihenfolge für den Verdachtsfall ist aufgeschrieben. (38)
- [ ] Für meine eigene Website steht ein fester Termin im Monat im Kalender. (51)
