# Agents / deploy-notities

Korte handleiding voor Cloud Agents en hosting. Geen secrets of tokens in deze file.

## Branchflow

| Branch | Rol |
|--------|-----|
| `staging` | Bron voor staging. Feature-PR’s landen hier. |
| `master` | Productiebron. Alleen via PR vanaf `staging`. |
| `deploy-staging` | Oud build-artefact (UAPI). Wordt niet meer door CI gebruikt; niet mergen. |

## Staging op cPanel (Hoasted, **noshell** — geen SSH)

Deploy gaat **niet** via cPanel `:2083` (Imunify360 WebShield challenge). Wel via HTTPS
naar `https://staging.gratisplanten.nl/deploy-hook.php` (poort 443).

### Serverlayout (vast; geen secrets)

| Pad | Functie |
|-----|---------|
| `/home/gratisplanten/.deploy/` | Config buiten docroot (`staging.php` / later `production.php`), mode `0700` |
| `/home/gratisplanten/app-staging` | Laravel-app buiten de webroot (`releases/<sha>`, `current`, shared `storage/`, `.env`) |
| `/home/gratisplanten/staging.gratisplanten.nl` | Docroot (`public/`-inhoud + `index.php` → app + `deploy-hook.php`) |
| `/home/gratisplanten/public_html` | Later prod-docroot (+ parked `gratisstekjes.nl`) |
| `/home/gratisplanten/app-prod` | Later prod-app |
| `/home/gratisplanten/repo-staging` | Legacy cPanel Git-clone (niet meer nodig voor hook-deploy) |

Shell/SSH blijft uit. **`POST /deploy/run`** blijft de betrouwbare migrate/cache-route nadat bestanden staan.

### Eenmalige hook-installatie

Zie **`deploy/hook/INSTALL.md`**. Kort:

1. `./scripts/make-deploy-hook-config.sh staging` (zet `DEPLOY_HOOK_TOKEN`, print config met hash).
2. Config → `/home/gratisplanten/.deploy/staging.php` (0600).
3. Upload `deploy/hook/deploy-hook.php` + `lib.php` naar de staging-docroot.

### GitHub secrets — exacte namen

**Environment `staging`**

| Secret | Rol |
|--------|-----|
| `DEPLOY_HOOK_TOKEN` | Bearer voor `/deploy-hook.php` (plaintext; op server alleen hash) |
| `DEPLOY_TOKEN` | Bearer voor `POST /deploy/run` |
| `STAGING_BASE_URL` | Staging-URL (HTTPS) |
| `STAGING_DB_HOST` | MySQL-host |
| `STAGING_DB_NAME` | Database |
| `STAGING_DB_USER` | DB-user |
| `STAGING_DB_PASS` | DB-wachtwoord |

**Environment `production`** (workflow `deploy-prod-hook.yml`, tags `v*.*.*`)

| Secret | Rol |
|--------|-----|
| `DEPLOY_HOOK_TOKEN` | Bearer voor `/deploy-hook.php` op `public_html` |
| `DEPLOY_TOKEN` | Bearer voor `POST /deploy/run` |
| `PROD_BASE_URL` | Productie-URL (HTTPS) |
| `PROD_DB_HOST` | MySQL-host |
| `PROD_DB_NAME` | Database |
| `PROD_DB_USER` | DB-user |
| `PROD_DB_PASS` | DB-wachtwoord |

**Repository of environment (gedeeld)**

`SITE_NAME`, `SMTP_HOST`, `SMTP_PORT`, `SMTP_SECURE`, `SMTP_USER`, `SMTP_PASS`, `SMTP_FROM`, `CRON_TOKEN`, `ADMIN_PASSWORD`.
Zet de `SMTP_*`-secrets in élke GitHub Environment die deployt (`staging` én `production`).
Ontbreken ze op `staging`, dan valt de workflow terug op repo-secrets. Dat is een andere mailbox
dan productie; de site zet `mail_log` dan op ok, maar de bevestigingsmails komen niet aan.


Optioneel: `POST_LOG_MINT_TOKEN` — header `X-Post-Log-Token` voor `POST /api/internal/post-logs` (plantjes + Grok Bot minten tracking-URL’s). Leeg = mint weigert. Zie `docs/post-log-mint.md`. Nooit committen; ops zet het op de server na merge.

Optioneel (nieuwsbrief Brevo, opt-out): secrets `BREVO_API_KEY`, `BREVO_NEWSLETTER_LIST_ID`, `BREVO_WEBHOOK_TOKEN` en variabele `BREVO_SYNC_ENABLED` (alleen `true` op production; staging blijft uit zodat de echte lijst niet geraakt wordt). Lege upload → bestaande server-waarden behouden. Zie `docs/nieuwsbrief.md`.

Optioneel: `ADMIN_DASHBOARD_EMAILS` — CSV met unieke account-e-mails voor Dashboard-menulink + `/beheer` zonder apart wachtwoord; bij lege upload behoudt de hook de bestaande server-waarde.

Optioneel: `APP_KEY` — alleen voor first-install. Bestaande server-`APP_KEY` en
`APP_PREVIOUS_KEYS` worden nooit overschreven (encrypted casts / Laravel
`previous_keys`). Hook schrijft timestamped `.env.backup-…` (0600, max 10) vóór rewrite.

Optioneel (backups): `BACKUP_ENCRYPTION_KEY` — AES-sleutel voor `backup:database-encrypted` / `/cron/backup`; bij lege upload behoudt de hook de bestaande server-waarde. Optionele variable `BACKUP_RETAIN_DAYS` (default 30). Zie `docs/backups.md`.

Optioneel (activatie-tipmail 0.79.2): environment **variables**
`ACTIVATION_REMINDER_ENABLED`, `ACTIVATION_REMINDER_ENABLED_AT`,
`ACTIVATION_REMINDER_AFTER_HOURS`; secret `REMINDER_TEST_RECIPIENTS` (CSV,
staging fail-closed). Lege upload → hook behoudt bestaande server-waarde of
app-default (uit). Geen waarden hardcoden in workflows.

`CPANEL_HOST` / `CPANEL_USER` / `CPANEL_API_TOKEN` zijn voor de HTTPS-hook-flow **niet** nodig (legacy UAPI-scripts blijven in `scripts/` voor handmatig allowlisted IP).

### Workflows

- **`deploy-staging-cpanel.yml`** — actief: push `staging` of `workflow_dispatch`. Build → zip → chunked upload → `/deploy/run` → smoke. Ontbrekende hele secret-set → skip (notice). Gedeeltelijk → fail. Hook 404 → fail met INSTALL-stappen. De deploy zelf staat in `_deploy-staging-attempt.yml`; bij een Imunify-blokkade (script-exit 75) volgt automatisch een nieuwe poging op een andere runner (max. 3), de run wordt alleen rood bij een echte fout of 3 blokkades.
- **`deploy-prod-hook.yml`** — tags `v*.*.*` + `workflow_dispatch`; environment `production`. **Niet** bij merges naar staging. Zelfde opzet als staging (`_deploy-prod-attempt.yml`, max. 3 pogingen op verse runners).
- **`backup.yml`** — dagelijks + `workflow_dispatch` (per omgeving tot 3 pogingen via `_backup-attempt.yml`, rood alleen bij een echte fout of 3 Imunify-blokkades): `GET /cron/backup` op staging én prod → download ciphertext → GitHub artifact (30 dagen). Vereist `CRON_TOKEN` + base-URL secrets; sleutel blijft op de server / in `BACKUP_ENCRYPTION_KEY`.
- **`stats-lezer.yml`** — `workflow_dispatch` met input `target` (`staging`|`production`): `POST /deploy/stats-lezer` → artisan `gp:stats-lezer`. Secrets: `GP_PLANTJES_EMAIL`, `GP_PLANTJES_PASSWORD`, `DEPLOY_TOKEN`, plus `STAGING_BASE_URL` / `PROD_BASE_URL`. Production pas na merge naar `master` + prod-deploy.
- **`normaliseer-locaties.yml`** — `workflow_dispatch` met `target` (`staging`|`production`, default staging) en `apply` (boolean, default false): `POST /deploy/normaliseer-locaties` → artisan `gp:normaliseer-locaties` (dry-run tenzij `apply=true`). Secrets: `DEPLOY_TOKEN` + base-URL. Geen PII in job-log (alleen user-id, label, land, reden).
- **`samenvoegen-vereniging-nop-emmeloord.yml`** — `workflow_dispatch` met `target` (`staging`|`production`, default staging) en `apply` (boolean, default false): `POST /deploy/samenvoegen-vereniging-nop-emmeloord` → artisan `gp:samenvoegen-vereniging-nop-emmeloord` (dry-run tenzij `apply=true`). Productie: eerst dry-run, dan `backup.yml` op production, dan `apply=true`. Secrets: `DEPLOY_TOKEN` + base-URL. Geen PII in job-log (alleen ids en aantallen). Geen mail aan leden.
- **`steden-aanbod.yml`** — `workflow_dispatch` met `target` (`staging`|`production`) + `refresh`/`alleen_boven`: `POST /deploy/steden-aanbod` → artisan `gp:steden-aanbod` (read-only; plaatsnamen + aantallen, geen PII).
- **`import-struikroven-agenda.yml`** — eenmalig `workflow_dispatch` (geen schedule) met `target` + `apply` (default false): `POST /deploy/import-struikroven-agenda` → artisan `gp:import-struikroven-agenda` uit `data/imports/struikroven-agenda-*.json` (idempotent op bron-URL + datum; Struikroven-vlag `organisatie_slug=struikroven`).
- **`import-meerbomen-uitdeeldagen.yml`** — `workflow_dispatch` met `target` + `apply` (default false): `POST /deploy/import-meerbomen-uitdeeldagen` → artisan `gp:import-meerbomen-uitdeeldagen` uit `data/imports/meerbomen-uitdeeldagen-*.json` (idempotent op bron-URL + start_datum; type `bomenhub`). Niet automatisch bij deploy: eerst dry-run, daarna `apply=true` op staging/prod.
- **`ledenupdate-mail.yml`** — eenmalig `workflow_dispatch` met `target` (`staging`|`production`) en `mode` (`dry-run`|`send`): `POST /deploy/ledenupdate-mail` → artisan `gp:ledenupdate-mail`. Send: eerst dry-run (abort bij falen), ids-guard t.o.v. dry-run, daarna per id send + sleep 180–240s (stop bij SMTP/fout). Secrets: `DEPLOY_TOKEN` + base-URL. Geen PII/e-mail in job-log.
- **`activatie-herinnering-dry-run.yml`** — `workflow_dispatch` met `target` (`staging`|`production`): `POST /deploy/activatie-herinnering` → artisan `gp:activatie-herinnering --dry-run` (alleen aantallen; nooit `--send`). Secrets: `DEPLOY_TOKEN` + base-URL.
- **`onbevestigd-verwijderen-dry-run.yml`** — `workflow_dispatch` met `target` (`staging`|`production`): `POST /deploy/onbevestigd-verwijderen` → artisan `gp:onbevestigd-verwijderen --dry-run` (alleen aantallen; nooit mail of verwijderen). Secrets: `DEPLOY_TOKEN` + base-URL. Production pas na merge naar `master` + prod-deploy en ja van de eigenaar.
- **`scripts/deploy-hook-upload.sh`** — client (chunk 5 MiB, sha256).
- **`scripts/make-deploy-hook-config.sh`** — token + `gh secret set` + print config-hash.
- **`deploy-staging.yml`** — **retired** (oude SSH). Alleen `workflow_dispatch` + `ALLOW_LEGACY_SSH_STAGING=1`. **Niet heractiveren** voor dataverhuis.
- **`migrate-stekjes-to-prod.yml`** — eenmalige handmatige VERHUIS (zie hieronder). Nooit automatisch.
- Legacy: `scripts/cpanel-deploy.sh` (UAPI `:2083`) alleen handmatig vanaf allowlisted IP.

### Eenmalige dataverhuis (oude staging.stekjes → gratisplanten_prod)

Workflow **`migrate-stekjes-to-prod.yml` heeft geen `environment:`** — anders overschrijft environment `production` de repo-secrets met oude plain-PHP prod-waarden.

| Bron | Secrets (**repo-level**, OUDE staging) |
|------|----------------------------------------|
| SSH | `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_PORT`, `DEPLOY_SSH_KEY`, `DEPLOY_KNOWN_HOSTS`, `DEPLOY_PATH` |
| APP_DIR | Workflow-input `old_app_dir` (optioneel) óf autodetect via `scripts/resolve-old-staging-app-dir.sh` (`index.php` → artisan-map, anders unieke sibling/`~/*` met artisan; nooit `app-prod`/`app-staging`) |
| DB | Optioneel: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` (alleen mysqldump-fallback; artisan-export leest de oude app-`.env`) |

| Doel | Secrets / URL (**repo-level**) |
|------|--------------------------------|
| HTTPS import | `PROD_DEPLOY_TOKEN` (= prod `DEPLOY_TOKEN`); BASE_URL default `https://gratisplanten.nl` (geen secret; optioneel repo-var `PROD_BASE_URL`) |

`DEPLOY_IMPORT_ENABLED` via `deploy-prod-hook.yml` → `workflow_dispatch` → `import_enabled=true|false` (tag-pushes blijven `false`). `deploy-hook-upload.sh` schrijft `DEPLOY_TOKEN` + `DEPLOY_IMPORT_ENABLED` naar de prod-`.env`.

**Run-stappen**

1. Tag-deploy prod (import uit).
2. `deploy-prod-hook` → `workflow_dispatch` met `import_enabled=true`.
3. Dry-run: `Migrate stekjes → prod` → `confirm=VERHUIS`, `dry_run=true`. Check fingerprint `VERSION` + `APP_URL_host` (staging.stekjes) + `count.*` (geen PII).
4. Import: zelfde migrate-workflow met `dry_run=false`.
5. `deploy-prod-hook` → `workflow_dispatch` met `import_enabled=false`. Spot-check login/aanbod (geen mailblast).

### Deploy-volgorde (staging)

1. CI build (`composer --no-dev`, Vite)
2. Zip-artefact (geen `.env` / `node_modules` / tests)
3. Chunked POST naar `/deploy-hook.php` + `.env` (0600); storage behouden
4. Na swap: herschrijf `~/.lsphp_restart.txt` (inhoud in account-home) + wacht op lsphp-recycle
5. Migrate/seed: primair hook `action=migrate` (artisan CLI in nieuwe release-map); fallback `POST /deploy/run` pas ná footer-versie van het artefact (**moet 200**)
6. Smoke: footer-versie (retries) + `/api/deelplekken` count ≥ JSON + staging noindex

### Prod (later)

Zelfde hook-patroon: `app-prod` + `public_html`. Parked `gratisstekjes.nl` → 301 naar `gratisplanten.nl`. `.env` zet `DEPLOY_ENDPOINT_ENABLED=true` zodat `/deploy/run` werkt.
