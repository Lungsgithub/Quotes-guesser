# Projekt-Handout – Quotes Guesser

Fach: BIN
Projektname: Quotes Guesser
Projektteam:
Jan – Backend, Login-/Signup-System,Sicherheit, PHP, Handout, Präsentation

Niklas – Datenbank, Datenaufbereitung, Spielmechanik, Frontend-Animation

### 1. Ursprung und Entstehung der Quotes

Die Quotes entstanden ursprünglich aus sogenannten Jägerweisheiten. Diese sind
spontan gesagte Aussagen, die bewusst aus ihrem ursprünglichen Kontext gezogen
wurden und als Erinnerung festgehalten wurden. Ziel war es nicht,
den ursprünglichen Sinn zu bewahren, sondern gerade durch deas Fehlen des Kontextes
einen humorvollen Effekt zu erzeugen.

Nach den Sommerferien und dem Schulwechsel an die Eckener Schule nahm diese
Sammlung stark zu. Immer mehr Mitschüler begannen solche Aussagen aufzuschreiben.
Dadurch wuchs die Sammlung und beinhaltete Aussagen vieler verschiedener Personen
der Klasse. Die Quotes entwickelten sich zu Insidern, die nicht nur für humorvolle
Situationen sorgten, sondern auch als Erinnerung an gemeinsame Erlebnisse dienten.

### 2. Projektidee und Motivation

Da die Quote-Sammlung im Laufe der Zeit sehr groß wurde entstand der Wunsch
diese nicht nur zu archivieren, sondern aktiv nutzbar zu machen. Die zentrale Idee
war, aus der Sammlung ein Spiel zu entwickeln.

### 3. Ideenfindung und Projektverlauf

Zu Beginn der Projektphase wurde Brainstorming durchgeführt.
Dabei entstand relativ schnell die Kernidee des Spiels:

Zu einer vorgegebenen Quote soll die Person erkannt werden,
die diese Aussage getätigt hat. Anfangs war geplant, den Spieler aus allen
bekannten Personen auswählen zu lassen. Im Verlauf der Projektarbeit
stellte sich jedoch heraus, dass diese Variante unübersichtlich und zeitaufwendig war,
und für Spieler frustrierend sein kann.

Daher wurde das Konzept angepasst:
Der Spieler erhält nun vier Auswahlmöglichkeiten von denen eine korrekt ist.
Diese Änderung führte zur deutlich verbesserten Spielbalance und Motivation.

### 4. Vorgehensmodell

Das Projekt wurde in einer inkrementellen Vorgehensweise umgesetzt.
Die Grundidee des Spiels stand von Beginn an fest, während einzelne Funktionen
ergänzt, angepasst, oder verworfen wurden, sobald neue Erkenntnisse
gewonnen wurden.

### 5. Technische Umsetzung und Arbeitsteilung

5.1 Login- und Benutzerverwaltung (Jan)

Das Projekt beinhaltet ein vollständiges Login- und Signup-System mit:
Fehlerbehandlung bei leeren Feldern
Prüfung auf bereits vorhandene Usernamen und E-Mails
Validierung der E-Mail-Adressen
Passwörter werden gehasht in der Datenbank gespeichert
Bereits korrekt eingegebene Daten bleiben bei fehlerhaften Eingaben behalten
Sicherheitsmechanismen gegen SQL-Injection und anderen Angriffen.

Die Grundlage bildete die Tutorial-Reihe „PHP Course for Beginners“
von Dani Krossing, die Jan vollständig geschaut und
eigenständig nach Programmiert hat. Dadurch erlangte er Kenntnisse in:
• PHP
• SQL
• Datenbankverbindungen
• Formularverarbeitung
• Sicherheit
• MVC-Grundlagen

5.2 Datenbank und Datenaufbereitung (Niklas)

Niklas übernahm die Erstellung und Verwaltung der Quote-Datenbank.
Download des vollständigen Discord-Chat-Logs
Entwicklung eines Python-Skriptes zur:

Bereinigung von Formatierungsfehlern
Entfernung gelöschter Nachrichten
Extraktion von Autor, Text, Datum und Uhrzeit
Export in eine SQL-Datei

Aufgrund uneinheitlicher Schreibweisen (z. B. verschiedene Trennzeichen oder
unklare Autorenangaben wie „ich“) traten viele Einzelprobleme auf
die teils manuell korrigiert werden mussten.

Dadurch erlange er weitere Kenntnisse in:

- Regex
- SQL
- PHP

### 6. Datenbankkonzept

Das Projekt verwendet zwei getrennte Datenbanken:

User-Datenbank:
Automatische ID als Primärschlüsse
Speicherung von:
• Username
• E-Mail
• Passwort-Hash

Quotes-Datenbank:
Ausschließlich lesender Zugriff
Keine Änderungen während des Spielbetriebs
Hohe Stabilität und Sicherheit
Vollständig Erstellt durch das Python-Skript

Die Trennung wurde bewusst gewählt, da die Quotes-Daten unveränderlich ist
aber User-Daten dynamisch sind. Außerdem kann das Projekt leichter weitergegeben
werden und Datenverlust wird vermieden.

### 7. Spielmechanik

Die Spielmechanik wurde gemeinsam umgesetzt:

1. Aufbau einer Datenbankverbindung
2. Laden einer zufälligen Quote
3. Ermitteln des realen Autors
4. Auswahl von drei zufälligen falschen Autoren
5. Speicherung in einem Array
6. Zufälliges Mischen der Reihenfolge
7. Anzeige von Quote und Antwortmöglichkeiten
8. Auswahl durch den Benutzer
9. Überprüfung der Antwort
10. Anpassung des Scores
11. Wiederholung des Ablaufs

12. AJAX und Benutzerinteraktion

Für das Projekt wurde AJAX eingesetzt, um:
• neue Quotes zu laden
• Antworten zu prüfen

Ohne die Seite neu zu laden. Dadurch bleibt der Spielfluss erhalten und
das Spiel wirkt moderner und reaktionsschneller.

9. Visuelles Feedback

Niklas entwickelte ein CSS-Overlay, das dem Spieler direktes Feedback
gibt: grüner Haken bei richtiger Antwort
rotes Kreuz bei falscher Antwort

Diese visuelle Rückmeldung verbessert die Benutzerführung und Motivation.

10. Schwierigkeiten im Projekt

kleinere Syntaxfehler in PHP und Python
Logikfehler während der Entwicklung

Diese konnten durch das erlernte Wissen selbstständig behoben werden.
Deutlich problematischer war der Discord-Chat-Log mit:
• uneinheitlicher Formatierung,
• verschiedenen Trennzeichen,
• inkorrekten Autorangaben.

Diese Probleme wurden durch Anpassung des Python-Skriptes und
manuelle Nachbearbeitung gelöst.

11. Testphase

Das Spiel wurde am 12.12 mit
Niklas, Jan, Lee und Sarah getestet.
Dabei wurden Spielfluss, Verständlichkeit und Stabilität überprüft
und einzelne Fehler behoben .

12. Zeitplanung, Zusammenarbeit und Ausblick

Die Projektarbeit begann frühzeitig, wuchs jedoch durch neue Ideen stetig an,
wodurch es gegen Ende zeitlich knapp wurde.
Die Zusammenarbeit verlief sehr gut, Aufgaben wurden fair verteilt und
Wissen gegenseitig vermittelt.

Mögliche Erweiterungen:
Mehrspieler-Modus an einem PC
Rundenbasierte Spielmodi
Highscore-System

13. Fazit

Quotes Guesser verbindet persönliche Erinnerungen mit fundierter Webentwicklung.
Das Projekt zeigt technische Kompetenz, Teamarbeit und reflektiertes Vorgehen und
erfüllt zentrale Anforderungen eines komplexen Informatikprojektes.
