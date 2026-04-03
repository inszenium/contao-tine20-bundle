# contao-tine20-bundle

Contao-Bundle für Terminal42 Notification Center, um Formularanfragen als Leads in Tine 2.0 CRM anzulegen.

## Funktionsumfang

- Tine 2.0 Gateway für Notification Center
- Lead-Erstellung in CRM
- optionaler Ziel-Container für gemeinsame Lead-Listen
- optionale Kontakt-Suche per E-Mail vor dem Anlegen
- optionales gemeinsames Adressbuch für Kontakte
- sprachabhängige Feldzuordnung über Notification Center
- erwarteter Umsatz per Token konfigurierbar

## Voraussetzungen

- Contao 5.7+
- terminal42/notification_center
- Zugangsdaten für Tine 2.0 JSON-RPC API

## Installation

Wenn das Bundle per Path-Repository eingebunden ist:

```bash
composer update inszenium/contao-tine20-bundle
php vendor/bin/contao-console contao:migrate
```

Alternativ über das Contao-Installtool beziehungsweise den Contao Manager die Datenbank aktualisieren.

## Konfiguration

### 1. Gateway anlegen

Im Notification Center ein Gateway vom Typ `Tine 2.0 CRM` anlegen.

Gateway-Felder:

- `Tine 2.0 URL`
- `Benutzername`
- `Passwort`
- `Lead-Name Vorlage`
- `Lead-Quelle`
- `Lead-Liste (Name)`
- `Adressbuch (Name)`

Hinweis:
Wenn URL, Benutzername oder Passwort leer bleiben, werden die Werte aus den Env-Variablen verwendet.

### 2. Env-Variablen optional setzen

```env
TINE20_URL=https://crm.example.tld
TINE20_USERNAME=api-user
TINE20_PASSWORD=secret
```

### 3. Message im Notification Center anlegen

Die Message muss das Gateway `tine20` verwenden. Danach steht in der Message der Bereich `Sprachen` zur Verfügung.

### 4. Sprachkonfiguration pflegen

In der Sprachkonfiguration (`tl_nc_language`) werden die fachlichen Felder gemappt.

Verfügbare Felder:

- `Lead-Name`
- `Beschreibung`
- `Erwarteter Umsatz`
- `Kontaktname`
- `Kontakt-E-Mail`
- `Firma`
- `Telefon`
- `Lead-Status`
- `Lead-Quelle`
- `Lead-Typ`

Beispielwerte:

- `Lead-Name`: `##calc_name## - Web-Anfrage`
- `Beschreibung`: `##raw_data##`
- `Erwarteter Umsatz`: `##calc_price##`
- `Kontaktname`: `##calc_name##`
- `Kontakt-E-Mail`: `##calc_email##`
- `Firma`: `##calc_company##`
- `Telefon`: `##calc_phone##`

### 5. Beispielkonfiguration

#### Beispiel: Gateway

- `Tine 2.0 URL`: `https://crm.example.tld`
- `Benutzername`: `api-user`
- `Passwort`: `secret`
- `Lead-Name Vorlage`: `##calc_name## - Anfrage von ##calc_company##`
- `Lead-Quelle`: `Website`
- `Lead-Liste (Name)`: `ledMAKERS`
- `Adressbuch (Name)`: `ledMAKERS`

#### Beispiel: Sprachkonfiguration

- `Lead-Name`: `##calc_name## - Web-Anfrage`
- `Beschreibung`: `##raw_data##`
- `Erwarteter Umsatz`: `##calc_price##`
- `Kontaktname`: `##calc_name##`
- `Kontakt-E-Mail`: `##calc_email##`
- `Firma`: `##calc_company##`
- `Telefon`: `##calc_phone##`
- `Lead-Status`: `offen`
- `Lead-Quelle`: `Website`
- `Lead-Typ`: `Kunde`

## Feldwerte in Tine

### Lead-Quelle

- `1` = Market
- `2` = Email
- `3` = Telefon
- `4` = Website

### Lead-Status

- `1` = offen
- `2` = kontaktieren
- `3` = Warten auf Feedback
- `4` = Quote gesendet
- `5` = akzeptiert
- `6` = verloren
- `7` = schreibgeschuetzt

### Lead-Typ

- `1` = Kunde
- `2` = Partner
- `3` = Reseller

## Technische Hinweise

- Lead-Container und Addressbook-Container werden über ihren Namen gesucht.
- Tine-Container-IDs sind Hash-Strings und dürfen nicht als Integer behandelt werden.
- Der erwartete Umsatz wird aus dem konfigurierten Token gelesen und für Tine numerisch normalisiert.
- Preisformate wie `ab 32.000 €` oder `32.000,50 €` werden verarbeitet.

## Verhalten bei Kontakten

- Zuerst wird nach bestehendem Kontakt per E-Mail gesucht.
- Wenn ein Kontakt gefunden wird, wird er dem Lead als Relation zugeordnet.
- Wenn kein Kontakt gefunden wird, wird ein neuer Kontakt angelegt.
- Wenn das Anlegen des Kontakts fehlschlägt, wird das Lead trotzdem gespeichert.

Wichtig:
Für das gemeinsame Adressbuch braucht der API-Benutzer in Tine Schreibrechte. Ohne diese Rechte kann kein neuer Kontakt im gemeinsamen Adressbuch erstellt werden.

## Troubleshooting

### Sprache fehlt in der Message

Für das Gateway `tine20` wird die Sprachpflege über `tl_nc_message` und `tl_nc_language` eingebunden. Wenn der Bereich `Sprachen` nicht sichtbar ist:

- Backend neu laden
- Cache leeren
- Datenbankmigration ausführen

### Feld fehlt in der Sprachkonfiguration

Wenn neue Felder wie `Erwarteter Umsatz` fehlen:

- `php vendor/bin/contao-console contao:migrate`
- oder Installtool/Contao Manager für DB-Update verwenden

### Kontakt wird nicht angelegt

Typische Ursachen:

- kein Schreibrecht auf das gemeinsame Tine-Adressbuch
- falscher Name des Addressbook-Containers
- leere oder falsch gemappte Kontakt-E-Mail

### Lead landet im persönlichen Ordner

Typische Ursachen:

- gemeinsamer Lead-Container nicht konfiguriert
- Name des Lead-Containers stimmt nicht exakt
- Bundle-Stand nicht aktuell

## Lizenz

Dieses Projekt steht unter der MIT-Lizenz. Details siehe [LICENSE](LICENSE).