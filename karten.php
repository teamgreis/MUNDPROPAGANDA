<?php
// Eigene Platzhaltertexte. Eine Karte pro Zeile, frei erweiterbar.
function zeilen($t) { return array_values(array_filter(array_map('trim', explode("\n", $t)))); }
return [
'nachrichten' => zeilen('
Wo bist du? Wir warten seit einer Stunde.
Hast du gestern wirklich Karaoke gesungen?
Kannst du mir 50 Euro leihen?
Wir müssen reden.
Wer hat meinen Joghurt gegessen?
Na, noch wach?
Deine Nachbarin hat sich über dich beschwert.
Kommst du Samstag zum Umzug helfen?
Warum steht ein Einkaufswagen in unserem Flur?
Hier ist dein Chef. Hast du kurz Zeit?
Ich habe gerade deine Suchanfragen gesehen.
Was wünschst du dir zum Geburtstag?
Bist du sauer auf mich?
Dein Paket liegt seit Wochen bei mir.
Erklär mir bitte dein neues Profilbild.
Du hast mich gerade in die Familiengruppe hinzugefügt?
Wie war das Date?
Kannst du heute auf meinen Hamster aufpassen?
'),
'antworten' => zeilen('
Neue Nummer, wer dis?
Ich bin in fünf Minuten da. Gefühlt.
Das war mein böser Zwilling.
Nur gegen Pizza.
Kein Kommentar ohne meinen Anwalt.
Lies das bitte mit trauriger Geige.
Ich dachte, das bleibt unter uns.
Frag die Katze, sie weiß alles.
Sorry, ich bin gerade sehr beschäftigt mit Nichtstun.
Das steht so in meinem Horoskop.
Du zuerst.
Ich kann alles erklären. Nur nicht jetzt.
Daumen hoch und nie wieder melden.
Technisch gesehen ist das legal.
Meine Mutter sagt, ich bin trotzdem toll.
Ich habe das Internet gelöscht.
Überweis erst mal, dann reden wir.
Das war Kunst.
Ich schlafe schon. Schnarch.
Wer fragt, und was springt für mich raus?
Bin im Funkloch. Seit 2019.
Ja. Nein. Vielleicht. Snacks?
Ich habe Zeugen, die das Gegenteil behaupten.
Das ist eine lange Geschichte mit einem Lama.
Lösch diese Nachricht und dich gleich mit.
Ich nenne das Selbstfürsorge.
Dafür bin ich emotional nicht angezogen.
Klingt nach einem Problem für Zukunfts-Ich.
Ich komme, aber nur als Hologramm.
Schick ein Beweisfoto.
Du bist blockiert, aber liebevoll.
Ich war’s nicht, ich war nur dabei.
Oh, die Verbindung bricht ab, krrr.
Das kostet extra.
Meine Therapie beginnt dank dir früher.
Ich antworte nach dem Mittagsschlaf, also Freitag.
Habe ich geträumt, dass du nett fragst?
Nimm es als Kompliment.
Ich habe schon Schlimmeres überlebt, zum Beispiel dich.
Sag nichts. Ich bringe Kuchen.
'),
];
