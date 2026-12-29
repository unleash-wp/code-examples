# Checkliste für das Code Review

Punkte mit einem **S** sind Sperren. Ist einer davon nicht erfüllt oder nicht geprüft, geht die Änderung nicht live.

## Sicherheit

- [ ] **S** Jede REST-Route, AJAX-Aktion und Formularaktion prüft `current_user_can()` oder hat einen Kommentar, warum sie öffentlich ist.
- [ ] **S** Geht es um einen bestimmten Eintrag, prüft der Code das Recht für diesen Eintrag, zum Beispiel `current_user_can( 'edit_post', $id )`.
- [ ] **S** Jedes Formular, das etwas ändert, prüft eine Nonce.
- [ ] **S** Jeder Wert von außen wird gesäubert, bevor er gespeichert oder verwendet wird.
- [ ] **S** Jeder Wert wird direkt bei der Ausgabe escaped.
- [ ] **S** Datenbankabfragen mit Werten laufen über `$wpdb->prepare()`.
- [ ] **S** Uploads prüfen das Recht, die Größe und den Dateityp auf dem Server.
- [ ] **S** Im Code stehen keine Passwörter, Schlüssel oder Zugänge.
- [ ] Jedes neue Paket oder Plugin ist geprüft und gepflegt, und WordPress kann die Aufgabe nicht selbst.
- [ ] Jede unterdrückte Meldung nennt die Regel und den Grund.

## Markup und Blöcke

- [ ] **S** Alle Seiten mit dem geänderten Block lassen sich im Editor ohne Meldung über ungültigen Inhalt öffnen.
- [ ] Jeder Text, jedes Bild und jeder Link lässt sich im Editor ändern.
- [ ] Ein leerer Block gibt nichts aus, auch keinen leeren Rahmen.
- [ ] Der Block hält die Belastungsprobe aus: doppelt so langer Text, ein sehr langes Wort, kein Bild, nur ein Eintrag, doppelt so viele Einträge, Schriftgröße 200 Prozent.
- [ ] Jedes Feld lässt sich über die Oberfläche füllen, speichern und neu laden. Ein freiwilliges lässt sich wieder leeren, ein leeres Pflichtfeld wird abgelehnt.
- [ ] Die Seite hat genau eine `h1`, und die Überschriften folgen der Reihenfolge.
- [ ] `wp-content/debug.log` hat nach dem Aufruf keine neue Zeile.

## Design-Regeln

- [ ] Farben, Schriften und Abstände kommen aus `theme.json`.
- [ ] Es gibt keinen neuen Block, wenn ein vorhandener gereicht hätte.
- [ ] Die Seite stimmt bei 390, 768 und 1440 Pixeln Breite und auf einem großen Bildschirm.
- [ ] Auch kombinierte Zustände sind lesbar: geöffnet oder ausgewählt, dazu Maus, Tastaturfokus und beides zugleich.
- [ ] Hat das Theme einen dunklen Modus, stimmt die Seite in der hellen und in der dunklen Ansicht.

## Barrierefreiheit

- [ ] Alle Links, Menüs und Formulare lassen sich mit der Tastatur bedienen.
- [ ] Beim Springen mit der Tabulatortaste sieht man immer, welches Element den Fokus hat.
- [ ] Bilder mit Inhalt haben einen Alternativtext, reine Schmuckbilder einen leeren.
- [ ] Text hebt sich genug vom Hintergrund ab, bei normaler Größe mindestens 4,5 zu 1.
- [ ] Jedes Formularfeld hat eine sichtbare Beschriftung.
- [ ] Wer im System weniger Bewegung eingestellt hat, sieht keine Animationen.

## Performance

- [ ] Bilder laden in passender Größe und in einem modernen Format wie WebP.
- [ ] Das große Bild oben auf der Seite wird nicht verzögert geladen.
- [ ] CSS und JavaScript eines Blocks laden nur, wenn der Block auf der Seite steht.
- [ ] Schriften liegen auf dem eigenen Server.
- [ ] Eine Liste mit 20 Einträgen löst nicht für jeden Eintrag eigene Datenbankabfragen aus.

## Updates

- [ ] **S** Kein benutzter Blockname und kein benutztes Feld wurde umbenannt oder entfernt.
- [ ] **S** Es gibt einen Stand, zu dem man zurückkann.
- [ ] Dateien, die ein Build erzeugt, wurden nicht von Hand geändert.
- [ ] Die Versionsnummer ist erhöht, und die Änderung ist beschrieben.
- [ ] Das Theme läuft mit der kleinsten Version von WordPress und PHP, die es nennt.
