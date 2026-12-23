# Versions-Historie

- 2.0.1 @ 23.12.2026 15:28
  - Änderung: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ im neuen Panel „Protokollierung und Debug“ statt im Experten-Bereich
  - interne Änderungen
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON)
  - update submodule CommonStubs
    - Panel „Protokollierung und Debug“ mit Modul-Informationen/Ressourcenverbrauch, verdeckte Felder mit _einblenden_, Zuordnung des WebHooks prüfbar, Datenfluss-Helfer, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.0 @ 20.12.2026 13:16
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
    - die übergeordnete Instanz wird beim Anlegen über die Konsole vorgeschlagen
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Unterstützung von `IPSModuleStrict`
    - Hilfsfunktionen für den Datenfluss (HEX-Kodierung bei `IPSModuleStrict`)
    - Fix: Datenfluss mit sehr großen Datenpaketen

- 1.9 @ 18.12.2026 11:39
  - Neu: optional Darstellungen statt Variablenprofilen (ab Symcon 9.0; Voreinstellung bei neuen Instanzen); bei Darstellungen werden keine Variablenprofile mehr angelegt, nicht mehr benutzte lassen sich im Experten-Bereich löschen
  - Fix: Dokumentation: Properties
  - Änderung: Konfigurationsformular: Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Variablenprofile werden erst beim Übernehmen der Konfiguration angelegt
  - Änderung: Mindestversion Symcon 8.0
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen
    - Formular: Modul-Informationen als Dialog und auch im Debug
    - CheckVarProfile4Value(): Texte auch ohne angelegtes Variablenprofil (Darstellungen)
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)

- 1.8.1 @ 07.12.2026 12:52
  - Fix: Schreibfehler in der Dokumentation
  - interne Änderungen
    - Übersetzungsschlüssel mit falschem Zeichen korrigiert
  - update submodule CommonStubs
    - Neu: MaskSecrets() zum Ausblenden von Geheimnissen im Debug
    - Neu: GetOAuthState(), CheckOAuthState(), ClearOAuthState()
    - Fix: UnregisterHook(); Tippfehler im Funktionsnamen UnregisterOAuth()

- 1.8 @ 01.12.2026 08:30
  - Fix: nach jedem Modul-Update musste unnötig „Update abschließen“ ausgeführt werden (falsche Versionsschwelle)
  - Fix: fehlende Angaben (Messzeitpunkt, Laufzeit, WLAN-Signal) in den empfangenen Daten setzen die Variablen nicht mehr auf 0
  - Fix: robustere Auswertung der empfangenen Daten; Daten werden bei inaktiver bzw. fehlerhaft konfigurierter Instanz ignoriert
  - Änderung: Button „IMPORT“ entfernt (war ohne Funktion)
  - Änderung: Versions-Historie aus README.md in CHANGELOG.md verschoben
  - interne Änderungen
    - GitHub-Action (Style-Check) entfernt
  - update submodule CommonStubs
    - GetArrayElem() korrigiert
    - GitHub-Action und Submodul .style entfernt

- 1.7 @ 11.05.2026 15:02
  - Fix: Änderung von deprecated php code
  - update submodule CommonStubs

- 1.6 @ 28.03.2026 10:16
  - Fix: Anpassung für IPS 9
  - update submodule CommonStubs

- 1.5 @ 02.01.2025 14:28
  - Fix: Link zur Dokumentation korrigiert
  - interne Änderung
  - update submodule CommonStubs

- 1.4 @ 06.02.2024 09:46
  - Verbesserung: Angleichung interner Bibliotheken anlässlich IPS 7
  - update submodule CommonStubs

- 1.3 @ 05.12.2023 15:23
  - Fix: fehlerhafte Variablenprofile korrigiert

- 1.2 @ 03.11.2023 11:06
  - Neu: Ermittlung von Speicherbedarf und Laufzeit (aktuell und für 31 Tage) und Anzeige im Panel "Information"
  - update submodule CommonStubs

- 1.1 @ 04.07.2023 14:44
  - Fix: README korrigiert (fehlende Images)
  - Vorbereitung auf IPS 7 / PHP 8.2
  - update submodule CommonStubs
    - Absicherung bei Zugriff auf Objekte und Inhalte

- 1.0 @ 09.02.2023 14:43
  - initiale Version
