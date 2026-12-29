MUNDPROPAGANDA, Prototyp

1. Alle Dateien in den Web-Ordner von my_webapp laden (PHP 8, HTTPS empfohlen).
2. Der Webserver-Benutzer muss dort den Ordner "data" anlegen/beschreiben dürfen.
3. Seite öffnen, Runde eröffnen, QR-Code teilen. Mindestens 3 Personen.

Lokal testen: php -S localhost:8000
(Zum Testen allein: normales Fenster, privates Fenster und zweiter Browser.)
Spielstände liegen als JSON in data/ und werden nach 24 h beim nächsten neuen Spiel gelöscht.
Der QR-Code nutzt eine Bibliothek von cdnjs.
