# Updates

Tapfolio aktualisiert sich über den [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) (5.7, mitgeliefert) direkt aus GitHub. Updates erscheinen unter **Dashboard → Aktualisierungen** und in der Plugin-Liste.

## Update-Kanal

**Ansprechpartner → Einstellungen → Updates**

| Kanal | Quelle |
|---|---|
| **Stabil (GitHub-Releases)** (Standard) | Releases des `main`-Branches; installiert wird die angehängte `tapfolio.zip` |
| **Beta (beta-Branch)** | Aktueller Stand des `beta`-Branches – ein Update erscheint, sobald dort die Version höher ist |

> Den Beta-Kanal nicht auf Produktivseiten verwenden.

Beim Wechsel werden die zwischengespeicherten Update-Daten verworfen. Zurück zu Stabil führt kein Downgrade durch.

## Releases erstellen

1. Version im Plugin-Header und in `TAPFOLIO_VERSION` (`tapfolio.php`) erhöhen, Changelog ergänzen.
2. Nach `main` mergen.
3. Tag pushen:

```bash
git tag v1.0.0
git push origin v1.0.0
```

Der Workflow `.github/workflows/release.yml` baut `tapfolio.zip` und hängt sie an das Release.

## Update wird nicht angezeigt

1. In der Plugin-Liste bei Tapfolio auf **Nach Updates suchen** klicken.
2. Der Ordner muss `tapfolio` heißen.
3. Der Server muss `github.com` und `api.github.com` erreichen.
