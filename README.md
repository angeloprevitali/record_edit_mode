# Record Edit Mode (TYPO3 v14)

Seit TYPO3 14.2 öffnen sich Inhaltselemente und Seiteneigenschaften im Layout-Modul in einem seitlichen **Kontext-Panel** («Quick Editing»). Diese Extension legt den Bearbeitungsmodus **für alle Backend-Benutzer** fest.

- Extension-Key: `record_edit_mode`
- Composer: `web-arts/record-edit-mode`
- Voraussetzung: TYPO3 ≥ 14.3

## Konfiguration

Die Einstellungen findest du unter *Admin Tools › Settings › Extension Configuration › record_edit_mode*.

| Option | Werte | Standard |
|---|---|---|
| `mode` | `classic` (immer volles Formular), `quick` (immer Kontext-Panel), `user` (jede Person entscheidet selbst) | `classic` |
| `excludeAdmins` | Administratoren behalten ihre eigene Einstellung | aus |

Nach einer Änderung führst du *Admin Tools › Maintenance › Flush TYPO3 and PHP Cache* aus und meldest dich einmal neu an.

## Funktionsweise

Ein Listener auf `BeforeLoadedUserTsConfigEvent` setzt `setup.override` für die Core-Benutzereinstellung «Use quick editing for records in the layout module». Der Core wird dabei nicht verändert, und JavaScript wird nicht überschrieben. In den Benutzereinstellungen erscheint die Option dann als vorgegeben.

Ohne Extension kann jede Person dieselbe Option selbst unter *Benutzereinstellungen* ein- oder ausschalten.
