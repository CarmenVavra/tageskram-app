# Handoff: Tageskram (Todos · Einkaufsliste · Finanzen)

## Overview
**Tageskram** ist eine deutschsprachige Alltags-App (Zielmarkt Österreich) mit drei Kernbereichen in einer Oberfläche:

1. **Todos** mit optionalem Start/Fälligkeit, gruppiert nach Überfällig / Heute / Geplant / Ohne Datum
2. **Einkaufsliste** mit verwaltbaren Geschäften, Filter, „Im Geschäft“-Fokusmodus und „Als Ausgabe verbuchen“
3. **Finanzen** (Einnahmen/Ausgaben) mit Monatsnavigation, Summenkarten und Aufschlüsselung nach Kategorie bzw. Geschäft

Dazu kommt eine **Übersicht** (Dashboard), eine **Designsystem-Seite** und ein **Hell-/Dunkelmodus**.

## About the Design Files
Die Dateien in `prototype/` sind **Design-Referenzen in HTML**: ein klickbarer Prototyp, der Aussehen und Verhalten zeigt. Es ist **kein Produktionscode zum Übernehmen**. Aufgabe ist, das Design in der Zielumgebung (React, Vue, SwiftUI, …) mit deren Mustern und Bibliotheken **nachzubauen**. Gibt es noch keine Umgebung, wähle das passendste Framework. Naheliegend ist Tailwind CSS mit CSS-Variablen als Tokens, denn die Farbrollen unten sind bereits so angelegt (siehe „Design Tokens“).

Der Prototyp ist als „Design Component“ (`.dc.html`) gebaut. Öffnen: `prototype/Tageskram Beere v2.dc.html` im Browser (`support.js` muss daneben liegen). Alle Styles stehen inline, die Logik steht im `<script>`-Block (Klasse `Component`). **Die Logik dort ist die Referenz für Geschäftsregeln**, siehe auch „State Management“.

## Fidelity
**Hi-fi.** Endgültige Farben, Typografie, Abstände und Interaktionen. Pixelnah nachbauen. Texte (deutsch) exakt übernehmen. Die Beispieldaten sind Platzhalter (Billa, Bipa, Hofer, dm, Spar, €-Beträge).

Hinweis zu den Screenshots: Desktop-Aufnahmen zeigen das 1440-px-Layout auf ca. 64 % verkleinert. Mobile-Aufnahmen zeigen den 390-px-Rahmen. Native Scrollleisten und kleine Textumbrüche in einzelnen Aufnahmen sind Aufnahme-Artefakte und gehören nicht zum Design. **Maßgeblich sind die Werte in diesem README und im Prototyp.**

---

## Screens / Views

Screenshots liegen in `screenshots/` (`desktop-NN-…`, `mobile-NN-…`).

### Globales Layout
**Desktop (Fensterbreite ≥ 1080 px)** – `desktop-01`
- Zeile: Sidebar links + Hauptbereich. Höhe 100vh, Hintergrund `bg`.
- **Sidebar** 252 px breit, Padding `26 16 16`, Hintergrund `surf`, rechts 1 px `line`, Flex-Spalte, gap 4.
  - Logo: 36×36 Quadrat, Radius 11, Hintergrund `pri`, weißes Häkchen (Stroke 3), kleiner Punkt unten rechts (12 px, `blue`, 2 px Rand `surf`). Wortmarke „Tageskram“ in Bricolage Grotesque 700, 23 px, Letter-Spacing −0.01em.
  - Navigation (Höhe 48, Padding `0 12`, Radius 12, gap 12, Schrift 16/600): *Übersicht*, *Todos* (Badge = Anzahl überfällig + heute fällig), *Einkaufsliste* (Badge = offene Artikel), *Finanzen*. Aktiv: Hintergrund `priT`, Text `priD`, Badge `pri` mit weißer Schrift. Inaktiv: Text `ink4`, Badge `fill`.
  - Trenner 1 px `line`, dann Sekundär-Einträge (Höhe 44, 15/600, `ink2`): *Geschäfte verwalten* (öffnet Modal), *Designsystem*, *Dunkelmodus/Hellmodus*.
  - Unten: gestrichelter Button „Mobil-Vorschau“ (nur Prototyp-Hilfe, nicht implementieren).
- **Hauptbereich**: scrollt intern, Padding `36 44 56`, Inhalt zentriert, max. 1080 px, vertikaler Abstand zwischen Blöcken 28.
- Zweispaltige Raster (Dashboard, Finanzen) erst ab **≥ 1240 px**, darunter einspaltig.

**Mobil (< 1080 px)** – `mobile-01`
- Spalte: **Top-Bar** (60 px, weiß, unten 1 px `line`, Logo 32 px + Wortmarke 21 px, rechts Icon-Buttons 44×44 für Hell/Dunkel und Designsystem) → **Inhalt** (Padding `20 16 24`, Block-Abstand 22) → **Tab-Bar** (68 px, 4 gleich breite Tabs: Übersicht, Todos, Einkauf, Finanzen; Icon in 60×32-Pille, Label 12/600; aktiv: Pille `priT`, Farbe `priTxt`).
- **FAB** (60×60, rund, `pri`, weißes Plus, Schatten `0 8px 22px rgba(120,36,76,.4)`) rechts 16 / unten 84, nur auf Todos, Einkauf, Finanzen. Er öffnet das jeweilige „Neu“-Formular.
- Im „Im Geschäft“-Modus ist die Tab-Bar ausgeblendet.
- Alle Modals sind Bottom-Sheets (siehe Modals).

### 1. Übersicht – `desktop-01`, `mobile-01`
Zweck: Tagesstand und Schnellzugriff.
1. **Kopf**: Datum lang (`Donnerstag, 26. November`, 15/600 `ink2`), H1 Begrüßung (`Guten Morgen` <11 Uhr, `Guten Tag` <18 Uhr, sonst `Guten Abend`), Zusammenfassung „*n* Todos heute fällig · *m* Artikel auf der Einkaufsliste“ (16 `ink2`).
2. **Quick-Add**: 3 Karten im Raster (3 Spalten, gap 12): *Neues Todo*, *Neuer Artikel*, *Neue Buchung* (mobil Kurzlabels *Todo/Artikel/Buchung*, Icon über Text, Höhe 96). Karte: `surf`, 1 px `line`, Radius 18, Icon in 40-px-Kreis (`priT`/`blueT`/`amberT`). Desktop: Höhe 68, Icon links.
3. **Saldo-Karte (Hero)**: Hintergrund `hero`, weiße Schrift, Radius 24, Padding `28 32` (mobil `22 20`), dekorativer Kreis 240 px `heroC` oben rechts (clip). Inhalt: „Saldo *Monat*“ (15/600, `#EBD3DE`), Link „Finanzen →“, Saldo in Bricolage 700, 52 px (mobil 42), Letter-Spacing −0.03em, Balken 10 px (Einnahmen `#8FD3EE`, Ausgaben `#F2A999`, Anteil nach Summe), darunter Einnahmen/Ausgaben (19/700) mit Farbpunkt.
4. **Raster** (2 Spalten ab 1240, gap 24; mobil 1 Spalte, gap 16):
   - Karte **Heute fällig**: Titel (Bricolage 700 20) + Zähler-Pille (`priT`), Link „Alle Todos“. Bis zu 5 Zeilen (überfällige zuerst), je Checkbox, Titel, Zeit-Chip. Leerzustand: „Für heute ist nichts mehr offen. Gönn dir eine Pause.“
   - Karte **Einkauf offen**: je Geschäft eine Zeile: Geschäfts-Badge, Vorschau der ersten 3 Artikel (`Milch 1,5 %, Bio-Eier, Bauernbrot +2`, Ellipsis), Anzahl, Chevron. Klick springt zur Einkaufsliste mit gesetztem Filter. Leerzustand: „Die Einkaufsliste ist leer.“

### 2. Todos – `desktop-02`, `mobile-02`
- Kopf: H1 „Todos“, Untertitel „*n* offen · *m* erledigt“ bzw. „Alles erledigt“. Desktop rechts Primär-Button „Neues Todo“.
- **Gruppen** (nur nicht leere, in dieser Reihenfolge): *Überfällig* (Punkt `neg`, Titel `negD`), *Heute* (`pri`/`priD`), *Geplant* (`malve`), *Ohne Datum* (`dotn`). Gruppenkopf: Punkt 8 px, Titel 13/700 Großbuchstaben, Letter-Spacing .07em, Anzahl 14/600 `ink2`.
- **Liste**: Container mit 1 px Trennlinien (gap 1 über Hintergrund `line`), Radius 18, 1 px Rand `line`, overflow hidden.
- **Zeile** (min. 60 px, `surf`, Hover `surf2`): [Checkbox-Hit 48×48 | Titel + Zeit-Chip | Desktop: Stift- und Papierkorb-Icon-Button je 40×40].
  - Checkbox 28 px rund, offen: 2 px `cbord`, weiß; erledigt: Füllung + Rand `blue`, weißes Häkchen.
  - Titel 17/500, Zeilenhöhe 1.3. Erledigt: durchgestrichen, `ink3`.
  - Zeit-Chip (13/600, Radius 8, Padding `2 8`): überfällig `negT`/`negD`, heute `priT`/`priD`, sonst `fill`/`ink4`.
  - Zeilenklick öffnet Bearbeiten-Modal, Checkbox-Klick schaltet Status (ohne Bearbeiten-Modal zu öffnen), Papierkorb öffnet Lösch-Bestätigung. **Mobil keine Icon-Buttons**: Löschen nur im Bearbeiten-Modal.
- **Erledigt** (einklappbar, Standard zu): Kopf-Button mit Chevron (dreht −90° ↔ 0°), Label „ERLEDIGT“ + Zähler-Pille (`blueT`/`blueD`).
- Leerzustand: „Alles erledigt. Schön, dass du so viel geschafft hast.“ bzw. „Noch keine Todos. Lege dein erstes an.“

### 3. Einkaufsliste – `desktop-03`, `mobile-03`
- Kopf: H1, Untertitel „*n* offen · *m* erledigt“; Buttons (Sekundär): „Geschäfte“ (öffnet Verwaltung), „Im Geschäft“; Desktop zusätzlich Primär „Artikel“.
- **Schnell-Eingabe**: Textfeld „Artikel eintippen, Enter drücken …“ + 48-px-Plus-Button. Enter legt Artikel an. Ist ein Geschäftsfilter aktiv, bekommt der Artikel dieses Geschäft.
- **Filter-Chips** (horizontal scrollbar, Höhe 44): *Alle*, je Geschäft (Farbpunkt), *Ohne Geschäft* (nur wenn Artikel ohne Geschäft existieren). Rechts im Chip Zähler der **offenen** Artikel. Aktiv: Rand `priTxt`, Hintergrund `priT`, Zähler `pri`/weiß.
- **Gruppen**: Bei Filter *Alle* nach Geschäft gruppiert (Badge + „*n* Artikel“, nur Geschäfte mit offenen Artikeln, zuletzt „Ohne Geschäft“). Bei konkretem Filter eine Liste ohne Kopf.
- **Zeile**: wie Todo-Zeile; nach dem Titel Mengen-Chip (14/600, `fill`, Radius 8), optional Betrag (14/600 `ink2`).
- **Verbuchen-Leiste** (nur wenn erledigte, unverbuchte Artikel im aktuellen Filter): Karte `blueT`, 1 px `blueB`, Radius 18. Titel „*n* Artikel erledigt“, Untertitel „Beträge zusammen: € x,xx“ bzw. „Kassenbetrag beim Verbuchen eintragen“, Button „Als Ausgabe verbuchen“.
- **Erledigt** einklappbar (Standard zu). Dort zusätzlich Geschäfts-Badge, wenn Filter *Alle*.
- **Fokusmodus „Im Geschäft“** – `desktop-04`, `mobile-04`: Hero-Karte „Im Geschäft / *Geschäftsname*“ (30 px), Button „Beenden“ (Outline weiß), Fortschrittsbalken und „*x* von *y* erledigt“ (bei Filter *Alle* + „ · Wähle unten dein Geschäft“). Schnell-Eingabe und Kopfbuttons sind ausgeblendet. **Größere Ziele**: Checkbox 40 px (Hit 64), Titel 21 px, Zeilenhöhe min. 76. Kein Bearbeiten/Löschen. Mobil ohne Tab-Bar.

### 4. Finanzen – `desktop-05`, `mobile-05`
- Kopf: H1 „Finanzen“, Untertitel „Einnahmen & Ausgaben im Überblick“; **Monats-Navigation** als Pille (weiß, Rand `line`, Radius 28): Zurück-Button 44 px, Monat `November 2026` (16/700, min. 136 px), Vor-Button. Desktop: Primär „Neue Buchung“.
- **Summenkarten** (Desktop 3 Spalten gap 16, mobil 2 Spalten gap 12, Saldo über volle Breite): Einnahmen (Icon ↑, `blueT`/`blueD`), Ausgaben (↓, `negT`/`negD`), Aktueller Saldo (Wallet, `priT`/`priTxt`, Betrag `negD` bei negativ, sonst `ink`). Betrag Bricolage 700, 28 px (mobil 24), nowrap.
- **Raster ab 1240**: links *Ausgaben nach* (1fr), rechts *Buchungen* (1.5fr); darunter einspaltig.
- **Ausgaben nach**: Segment *Kategorie | Geschäft*. Zeilen absteigend nach Summe: Punkt, Name, Betrag (700), Anteil in %, darunter Balken 10 px auf `fill`-Spur (Breite relativ zum größten Wert, min. 3 %). Leer: „Keine Ausgaben in diesem Monat.“
- **Buchungen**: Segment *Alle | Einnahmen | Ausgaben*. Gruppiert nach Tag (neueste zuerst), Tageskopf `Heute / Gestern / Di., 24. Nov.` (14/700 Großbuchstaben `ink2`). Zeile (min. 68): Titel 17/600, darunter Kategorie-Badge + optional Geschäfts-Badge, rechts Betrag (Bricolage 700 18, Einnahme `+ € …` in `blueD`, Ausgabe `− € …` in `negD`), Desktop Edit/Löschen-Icons. Leer: „Keine Buchungen in diesem Monat.“

### 5. Designsystem – `desktop-11` … `desktop-15`
Referenzseite im Prototyp: Marke, Farben (inkl. Hex und Rolle), Typografie, Abstände/Radien/Touch-Ziele, Komponenten (Buttons, Status-Badges, Checkbox, Felder/Chips/Segment, Modal) und Dunkelmodus-Werte. Nur als Spezifikation gedacht, **nicht** als Produktseite nachzubauen.

### Modals (alle eigene Komponenten, keine nativen Dialoge) – `desktop-06` … `desktop-10`, `mobile-06/07`
- **Overlay**: absolut über der ganzen App, `rgba(45,30,52,.5)` (dunkel `rgba(6,3,9,.66)`). Klick auf Overlay und `Esc` schließen. Klick im Dialog schließt nicht.
- **Dialog Desktop**: zentriert, Padding außen 24, Breite 100 % bis max. **500 px** (Bestätigung 440 px), Radius 22, Schatten `0 24px 70px rgba(45,30,52,.35)`, 1 px `line`, max-Höhe fast Viewport, scrollt intern.
- **Dialog Mobil**: Bottom-Sheet, volle Breite, Radius `26 26 0 0`, max. 92 % Höhe, oben Griff 40×4, Radius 2, `grab`.
- **Kopf**: Titel Bricolage 700 24, Schließen-Button 44×44. Formularfelder darunter mit Padding `12 24 24`, Abstand 18.
- **Fußzeile**: links optional „Löschen“ (Textbutton `negD`, nur beim Bearbeiten), rechts „Abbrechen“ (Sekundär) und „Speichern“ (Primär, `type=submit`; Enter im Formular speichert). Auf Desktop wird beim Öffnen das erste Feld fokussiert.

Formulare:
| Modal | Felder |
|---|---|
| **Todo** (neu/bearbeiten) | *Was* (Pflicht, Text) · *Wann* Datum + Zeit (optional) · *Bis wann* Datum + Zeit (optional) mit Schnellchips *Heute / Morgen / Kein Datum* · beim Bearbeiten *Status* Segment *Offen \| Erledigt* |
| **Artikel** | *Was* (Pflicht) · *Wo* Chips: *Kein bestimmtes Geschäft* + alle Geschäfte (optional) · *Wieviel* Freitext (z. B. „2x“, „500 g“) · *Betrag* € (optional, 140 px breit; Hinweis: „Beträge werden beim Verbuchen als Ausgabe zusammengerechnet.“) · beim Bearbeiten *Status* |
| **Buchung** | Segment *Ausgabe \| Einnahme* (Ausgabe aktiv `negT/negD`, Einnahme `blueT/blueD`) · *Bezeichnung* (Pflicht) · *Betrag* (Pflicht, Präfix „€“) · *Datum* (Standard heute) · *Kategorie* Chips · *Geschäft* Chips (**nur bei Ausgabe**, optional) |
| **Einkauf verbuchen** | Zusammenfassung „*n* erledigte Artikel“ + Namen · *Betrag* (Pflicht, vorbefüllt mit Summe der Artikelbeträge, wenn vorhanden) · *Bezeichnung* (vorbefüllt „Einkauf *Geschäft*“) · *Geschäft* · *Kategorie* (Standard Lebensmittel, bei dm/Bipa Drogerie) · *Datum*; Primärbutton „Verbuchen“ |
| **Geschäft** | *Name* (Pflicht) · *Farbe* 8 Swatches (Hue 75, 25, 350, 295, 245, 200, 165, 120; Swatch 32 px, Hit 44–48) · Live-Vorschau des Badges |
| **Geschäfte verwalten** | Liste: Badge, „*n* offen“ bzw. „Nichts offen“, Stift, Papierkorb · Buttons „Neues Geschäft“ (Primär), „Fertig“. Bearbeiten/Löschen führt nach dem Speichern bzw. Abbrechen zurück zur Liste |
| **Löschen bestätigen** | 52-px-Kreis `negT` mit Papierkorb, Titel (Bricolage 700 24), Text 17 `ink2`, Buttons „Abbrechen“ / „Löschen“ (`neg`, weiß) gleich breit |

Bestätigungstexte: *Todo löschen?* – „„Titel“ wird dauerhaft gelöscht.“ · *Artikel löschen?* – „„Titel“ wird von der Einkaufsliste entfernt.“ · *Buchung löschen?* – „„Titel“ (€ x,xx) wird dauerhaft gelöscht.“ · *Geschäft löschen?* – „„Name“ wird gelöscht. *n* Einträge verlieren ihre Zuordnung, bleiben aber erhalten.“

**Toast** (nach Aktionen): unten mittig (Desktop 28 px, mobil über der Tab-Bar), Hintergrund `toast`, weiß, Radius 16, min. 52 px, optionaler Aktions-Button (z. B. „Ansehen“ → Finanzen), verschwindet nach 4,5 s. Texte: „Todo gespeichert / hinzugefügt“, „Artikel gespeichert / hinzugefügt“, „Buchung gespeichert / hinzugefügt“, „Gelöscht“, „€ x,xx als Ausgabe verbucht“.

---

## Interactions & Behavior
- **Navigation**: Sidebar/Tab-Bar wechselt die Seite und scrollt den Inhalt nach oben. Seitenwechsel beendet den Fokusmodus.
- **Hover** (Desktop): Zeilen `surf2`, Primärbutton `priH`, Sekundärbutton `bg`, Icon-Buttons `fill` (Löschen: `negT`/`negD`), Nav `brightness(.96)`. **Active**: Quick-Add-Karte `scale(.98)`.
- **Fokus**: Eingabefelder Rand `priTxt` + 3 px Ring `priT`.
- **Übergänge**: nur Checkbox-Hintergrund (.15 s), Chevron-Drehung (.2 s), Fortschrittsbalken (.25 s). Keine weiteren Animationen.
- **Abhaken** ist ein Tipp; es gibt kein Undo. Erledigte Todos wandern in „Erledigt“, erledigte Artikel in „Erledigt“ der Einkaufsliste.
- **Verbuchen**: erzeugt eine Ausgabe, markiert die enthaltenen Artikel als verbucht (verschwinden aus der Liste), springt im Finanzbereich auf den Monat des Buchungsdatums.
- **Geschäft löschen**: Artikel und Buchungen bleiben, nur die Zuordnung wird geleert. Stand ein Filter darauf, wird er auf *Alle* gesetzt.
- **Validierung** (erst nach Klick auf Speichern/Verbuchen): leere Bezeichnung → Rand `neg` + „Bitte eine Bezeichnung eingeben.“ · fehlender Betrag → „Bitte einen Betrag eingeben.“ (Verbuchen: „Bitte den Kassenbetrag eingeben.“) · leerer Geschäftsname → „Bitte einen Namen eingeben.“ Formulare bleiben dabei offen.
- **Beträge parsen**: Komma als Dezimaltrenner; enthält die Eingabe ein Komma, werden Punkte als Tausendertrenner entfernt; ohne Komma gilt ein Punkt als Dezimaltrenner; „€“ und Leerzeichen werden ignoriert; Wert muss > 0 sein, Rundung auf Cent.
- **Responsive**: ≥ 1080 px Desktop-Layout (Sidebar, Icon-Buttons in Zeilen); < 1080 px Mobil-Layout (Tab-Bar, FAB, Bottom-Sheets, keine Zeilen-Icons). Zweispaltige Raster ab 1240 px.
- **Dunkelmodus**: Umschalten per Button (Sidebar „Dunkelmodus/Hellmodus“, mobil Mond/Sonne in der Top-Bar). Startwert konfigurierbar: hell / dunkel / System (`prefers-color-scheme`).
- **Tastatur**: `Esc` schließt Modals, `Enter` in der Schnell-Eingabe fügt hinzu, `Enter` in Formularen speichert.

## State Management
Zentraler Zustand (im Prototyp ein Objekt, in der Zielumgebung z. B. Store/Server):

```
stores:  [{ id, name, hue }]
todos:   [{ id, title, startDate:'YYYY-MM-DD'|'', startTime:'HH:MM'|'', dueDate, dueTime, done }]
items:   [{ id, title, storeId|'', qty:string, price:number(0=leer), done, booked }]
txs:     [{ id, type:'in'|'out', title, amount:number>0, date:'YYYY-MM-DD', cat, storeId|'' }]
UI:      page, modal{type,id,…}, form, formErr, shopFilter('all'|storeId|'none'), focus(bool),
         doneTodosOpen, doneShopOpen, finYear/finMonth, finFilter('all'|'in'|'out'),
         breakdown('cat'|'store'), toast, dark(bool|null)
```
Kategorien: Ausgabe *Lebensmittel, Drogerie, Wohnen, Mobilität, Freizeit, Gesundheit, Sonstiges*; Einnahme *Gehalt, Nebenverdienst, Sonstiges*.

**Todo-Gruppierung** (nur offene; erledigte → Erledigt):
- *Überfällig*: Fälligkeitsdatum < heute, oder = heute mit Fälligkeitszeit < jetzt.
- *Heute*: Fälligkeit = heute; oder Fälligkeit in der Zukunft, aber Start ≤ heute; oder nur Start ≤ heute.
- *Geplant*: alles Übrige mit Datum.
- *Ohne Datum*: weder Start noch Fälligkeit.
- Sortierung innerhalb: `(dueDate||startDate) + (dueTime||startTime)` aufsteigend; ohne Zeit ans Ende des Tages.

**Zeit-Chip-Text**: gleicher Tag `Heute, 19:30–21:00` / `Heute, ab 19:30` / `Heute, bis 17:30` · verschiedene Tage `Fr., 28. Nov., 08:30 → So., 30. Nov.` · nur Fälligkeit `Bis heute, 17:30` / `Bis Di., 24. Nov.` · nur Start `Ab morgen, 19:30`. Relative Tage: *Heute/Morgen/Gestern*, sonst `Wochentag kurz, Tag. Monat kurz` (`de-AT`).

**Geldformat**: `Intl.NumberFormat('de-AT', {style:'currency', currency:'EUR'})` → `€ 1.234,50`. Vorzeichen: Einnahme `+ € …`, Ausgabe und negativer Saldo mit Minuszeichen `−` (U+2212).

**Datenabfragen**: Im Prototyp gibt es keine Server-Calls. Für eine echte App sind CRUD für Geschäfte, Todos, Artikel, Buchungen nötig. Monatsabfrage der Buchungen nach `date`-Präfix `YYYY-MM`.

---

## Design Tokens

### Farben (Rollen als CSS-Variablen; Hell / Dunkel)
```css
:root {
  --bg:#F7F3F5;   --surf:#FFFFFF; --surf2:#FBF7F9; --surf3:#F3ECF0; --fill:#F1EAEE;
  --line:#E8DFE4; --bord:#CDC3CB; --inpb:#958A97; --grab:#D8CFD6; --outer:#EAE4E8;
  --ink:#2D4159;  --ink2:#5B6678; --ink3:#6A7486; --ink4:#3F4D63; --cbord:#8A94A6; --dotn:#B8B2BA;
  --pri:#78244C;  --priTxt:#78244C; --priD:#59253A; --priT:#F4E4EC; --priH:#681F42;
  --hero:#78244C; --heroC:#8A2D5A; --malve:#895061;
  --blue:#0677A1; --blueT:#DCEEF6; --blueD:#045A79; --blueB:#BCDCEA;
  --neg:#B5442F;  --negT:#FBE8E2;  --negD:#9A3422;
  --amberT:#FBF0D4; --amberD:#7A4F00; --toast:#2D4159; --segA:#FFFFFF;
}
.dark {
  --bg:#150F19;   --surf:#1F1726; --surf2:#281E30; --surf3:#30263A; --fill:#2C2235;
  --line:#392D43; --bord:#55465F; --inpb:#8B7D95; --grab:#4B3F55; --outer:#0E0A11;
  --ink:#F1EBF3;  --ink2:#C0B6C9; --ink3:#A89DB3; --ink4:#D6CDDE; --cbord:#8F8399; --dotn:#6D6177;
  --pri:#A93B6F;  --priTxt:#F0A6C8; --priD:#F6C6DD; --priT:#3E1D31; --priH:#BE4A82;
  --hero:#5F1C3B; --heroC:#74294F; --malve:#BE7F94;
  --blue:#1479A6; --blueT:#12313F; --blueD:#8CD3EE; --blueB:#21495A;
  --neg:#C9503A;  --negT:#3F211C;  --negD:#F5A99A;
  --amberT:#3A2D12; --amberD:#F1C76E; --toast:#4A3C55; --segA:#4A3C57;
}
```
Rollen:
- **Primär (Beere)** `#78244C`, dunkel `#59253A`, Hover `#681F42`, Fläche `#F4E4EC` – Aktionen, aktive Navigation, Hero. Quellfarben der Palette: `#59253A`, `#78244C`, `#895061`, `#0677A1`, `#2D4159`.
- **Ozeanblau** `#0677A1` – Erledigt und Einnahmen. **Malve** `#895061` – „Geplant“, Akzent.
- **Offen** = Amber (`amberT`/`amberD`) · **Überfällig / Ausgabe / Löschen** = Rot (`neg*`).
- Konstante Farben (modusunabhängig): Hero-Text `#EBD3DE`, Hero-Balken Einnahmen `#8FD3EE`, Ausgaben `#F2A999`, Text auf Primär `#FFFFFF`.
- Text/Hintergrund-Kontrast ≥ 4,5:1 in beiden Modi (Primärtext im Dunkelmodus `#F0A6C8` statt Füllfarbe).
- **Geschäfts-/Kategorie-Badges** über OKLCH mit Hue je Eintrag. Hell: Hintergrund `oklch(0.94 0.045 H)`, Text `oklch(0.36 0.09 H)`, Punkt `oklch(0.68 0.13 H)`. Dunkel: `oklch(0.32 0.06 H)`, `oklch(0.88 0.08 H)`, `oklch(0.72 0.14 H)`. Beispiel-Hues Geschäfte: Billa 75, Bipa 350, Hofer 245, dm 295, Spar 165. Kategorien: Lebensmittel 150, Drogerie 350, Wohnen 245, Mobilität 75, Freizeit 295, Gesundheit 25, Sonstiges 200, Gehalt 165, Nebenverdienst 110. Badge: Höhe 26, Padding `0 10`, Radius 13, 13/600, Punkt 8 px, gap 6.

### Typografie
- Display: **Bricolage Grotesque** 500–700 (Google Fonts, `opsz` 12–96) für Titel, Wortmarke, Beträge.
- UI: **Figtree** 400–700 für alles andere.
- Skala: Hero-Betrag 52 (mobil 42)/700, −0.03em · H1 36 (mobil 30)/700, −0.025em, 1.1 · Karten-Titel/H2 20/700 · Modal-Titel 24/700 · Betrag in Karten 28 (mobil 24)/700 · Listentext 17/500 · Fließtext 16/400 · Button/Label 16 bzw. 14/600 · Chip 15/600 · Badge 13/600 · Tab-Label 12/600 · Gruppenkopf 13/700 Großbuchstaben +.07em.
- Eingabefelder 16 px (verhindert iOS-Zoom).

### Abstände, Radien, Ziele
- Raster 4 px: 4, 8, 12, 16, 24, 32, 48. Kartenpadding 20–24, Block-Abstand 28 (mobil 22), Raster-gap 24/16.
- Radien: 8 (Badges, Chips klein) · 12 (Buttons, Felder, Nav) · 18 (Listen, Karten klein) · 20 (Karten) · 24 (Hero) · 22 (Dialog) · 26 (Bottom-Sheet oben) · 999 (Chips, Checkbox).
- **Touch-Ziele** mind. 44 px (Standard 48, Checkbox-Hit 48, Fokusmodus 64).
- Buttons: Höhe 48, Padding `0 22`, Radius 12, 16/600. Primär `pri`/weiß · Sekundär weiß + 1.5 px `bord` · Gefahr `neg`/weiß · Text (Gefahr `negD`, Link `priTxt`) · deaktiviert `fill` + `ink3`.
- Felder: Höhe 48, Radius 12, 1.5 px `inpb`, Padding `0 14`, Fehler Rand `neg`. Chips: Höhe 40 (mobil 44), Radius 22, Padding `0 16`, 1.5 px `bord`; aktiv Rand `priTxt` + `priT`. Segment: Container `fill`, Padding 4, Radius 13, Button Radius 10; aktiv `segA` mit Schatten `0 1px 2px rgba(45,30,52,.15)` (Offen = Amber, Erledigt = Blau, Ausgabe = Rot, Einnahme = Blau).
- Schatten: Dialog `0 24px 70px rgba(45,30,52,.35)`, Toast `0 10px 30px rgba(45,30,52,.35)`, FAB `0 8px 22px rgba(120,36,76,.4)`.

## Assets
- **Keine Bilder.** Icons sind einfache Linien-Icons (Stroke 2, `round` Caps/Joins, 24-px-Raster; Pfade im `ic`-Objekt der Prototyp-Logik: home, todo, cart, wallet, plus, check, trash, pencil, x, chevrons, store, grid, arrow, up/down, pin, sun, moon). In der Zielumgebung kann ein gleichartiges Icon-Set (z. B. Lucide) genutzt werden.
- Logo: Beere-Quadrat mit weißem Häkchen und blauem Punkt, Wortmarke „Tageskram“. Es handelt sich um eine Platzhalter-Marke.
- Schriften über Google Fonts (Bricolage Grotesque, Figtree).

## Files
- `prototype/Tageskram Beere v2.dc.html` – **Referenz-Prototyp** (Beere-Palette, Hell/Dunkel, alle Seiten und Modals). Logik im `<script data-dc-script>`, Props im `data-props`: `modus` (hell/dunkel/system), `ansicht` (auto/mobil), `erledigteOffen`.
- `prototype/support.js` – Laufzeit, die der Prototyp zum Öffnen braucht (nicht übernehmen).
- `screenshots/` – 19 Desktop- und 10 Mobil-Aufnahmen (Hell und Dunkel, Modals, Designsystem).

### Screenshot-Index
| Datei | Inhalt |
|---|---|
| desktop-01 / mobile-01 | Übersicht |
| desktop-02 / mobile-02 | Todos |
| desktop-03 / mobile-03 | Einkaufsliste |
| desktop-04 / mobile-04 | Einkauf „Im Geschäft“ |
| desktop-05 / mobile-05 | Finanzen |
| desktop-06 / mobile-06 | Modal / Sheet „Neue Buchung“ |
| desktop-07 / mobile-07 | Modal / Sheet „Todo bearbeiten“ |
| desktop-08 | Löschen bestätigen |
| desktop-09 | Einkauf verbuchen |
| desktop-10 | Geschäfte verwalten |
| desktop-11 … 15 | Designsystem (Marke, Farben, Typografie, Abstände, Komponenten, Dunkelmodus) |
| desktop-16 … 19, mobile-08 … 10 | Dunkelmodus: Übersicht, Todos, Einkaufsliste, Finanzen |
