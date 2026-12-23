# IPSymconPowrPilot

[![IPS-Version](https://img.shields.io/badge/Symcon_Version-8.2+-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
![Code](https://img.shields.io/badge/Code-PHP-blue.svg)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/)

## Dokumentation

**Inhaltsverzeichnis**

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Installation](#3-installation)
4. [Funktionsreferenz](#4-funktionsreferenz)
5. [Konfiguration](#5-konfiguration)
6. [Anhang](#6-anhang)
7. [Versions-Historie](#7-versions-historie)

## 1. Funktionsumfang

Übernahme der Daten von dem "do it yourself" Smartmeter-Interface _PowrPilot_ von ([stall.biz](https://www.stall.biz/project/der-powrpilot-stromzaehler-smartmeter-interface-fuer-die-hausautomation)).

Getestet mit der PowrPilot-Version **17**.

## 2. Voraussetzungen

 - Symcon ab Version 8.2
 - ein PowrPilot-Zählermodul

Hinweis: Die Statusvariablen werden ausschließlich vom Modul beschrieben; ein `SetValue()` aus eigenen Skripten auf diese Variablen ist nicht möglich (ab Version 2.0).

## 3. Installation

### a. Laden des Moduls

Die Webconsole von IP-Symcon mit _http://\<IP-Symcon IP\>:3777/console/_ öffnen.

Anschließend oben rechts auf das Symbol für den Modulstore (IP-Symcon > 5.1) klicken

![Store](docs/de/img/store_icon.png?raw=true "open store")

Im Suchfeld nun _PowrPilot_ eingeben, das Modul auswählen und auf _Installieren_ drücken.

#### Alternatives Installieren über Modules Instanz (IP-Symcon < 5.1)

Die Webconsole von IP-Symcon mit _http://\<IP-Symcon IP\>:3777/console/_ aufrufen.

Anschließend den Objektbaum _öffnen_.

![Objektbaum](docs/de/img/objektbaum.png?raw=true "Objektbaum")

Die Instanz _Modules_ unterhalb von Kerninstanzen im Objektbaum von IP-Symcon mit einem Doppelklick öffnen und das  _Plus_ Zeichen drücken.

![Modules](docs/de/img/Modules.png?raw=true "Modules")

![Plus](docs/de/img/plus.png?raw=true "Plus")

![ModulURL](docs/de/img/add_module.png?raw=true "Add Module")

Im Feld die folgende URL eintragen und mit _OK_ bestätigen:

```
https://github.com/demel42/IPSymconPowrPilot.git
```

Anschließend erscheint ein Eintrag für das Modul in der Liste der Instanz _Modules_.

### b. Einrichtung des Geräte-Moduls

In IP-Symcon nun unterhalb des Wurzelverzeichnisses die Funktion _Instanz hinzufügen_ (_CTRL+1_) auswählen, als Hersteller _stall.biz_ und als Gerät _PowrPilot_ auswählen.
Es wird automatisch eine I/O-Instanz vom Type Server-Socket angelegt und das Konfigurationsformular dieser Instanz geöffnet.

Hier die Portnummer eintragen, an die der PowrPilot Daten schicken soll und die Instanz aktiv schalten.

In dem Konfigurationsformular der PowrPilot-Instanz kann man konfigurieren, welche Variablen übernommen werden sollen.

### c. Anpassung des PowrPilot

Der PowrPilot muss in zwei Punkten angepaast werden

- Einrichten der IP von IP-Symcon
```
http://<ip des PowrPilot>/?ccu:<ip von IPS>:
```
- aktivieren der automatischen Übertragung
```
http://<ip des PowrPilot>/?param:12:<port von IPS>:
```
damit schickt der PowrPilot zyklisch die Daten.

Gemäß der Dokumentation sind die 4 Zähler im PowrPilot zu konfigurieren (_Modus_ und _Impuls/Einheit_) sowie ggfs der aktuelle Wert des Zählers einzustellen.

## 4. Funktionsreferenz

## 5. Konfiguration

#### Properties

| Eigenschaft                           | Typ      | Standardwert | Beschreibung |
| :------------------------------------ | :------  | :----------- | :----------- |
| Darstellungen statt Variablenprofilen | boolean  | _[1]_        | Darstellungen statt Variablenprofilen verwenden (ab Symcon 9.0) _[1]_ |

_[1]_: Darstellungen statt Variablenprofilen<br>
Die Variablen erhalten statt der Variablenprofile des Moduls (`PowrPilot.*`) Darstellungen (_Wertanzeige_ mit Einheit und Nachkommastellen, beim Schaltausgang mit den Texten Aus/An).
Bei Darstellungen legt das Modul keine Variablenprofile an; vorhandene bleiben erhalten und lassen sich im Experten-Bereich mit „Nicht mehr benutzte Variablenprofile löschen“ entfernen (nur Profile, die keine Variable mehr verwendet; Verwendung z. B. in Skripten wird nicht geprüft).
Voreinstellung: bei einer neu angelegten Instanz Darstellungen, bei bestehenden Instanzen weiterhin Variablenprofile. Eine eigene Darstellung bzw. ein eigenes Profil an einer Variable hat Vorrang. Unter Symcon < 9.0 ist die Einstellung nicht sichtbar.

Im Panel _Protokollierung und Debug_ stehen die Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_.

#### Variablenprofile

Es werden folgende Variablenprofile angelegt (nur ohne Darstellungen, siehe _[1]_):
* Integer<br>
PowrPilot.sec,
PowrPilot.Wifi

* Float<br>
PowrPilot.kW,
PowrPilot.kWh

* Boolean<br>
PowrPilot.Switch

## 6. Anhang

GUIDs
- Modul: `{3EAACC75-ADCF-AC0E-C663-768ED814A722}`
- Instanzen:
  - PowrPilot: `{0003E135-D3AE-16BD-AA4B-753FACFC58A1}`

## 7. Versions-Historie

Siehe [CHANGELOG.md](CHANGELOG.md).
