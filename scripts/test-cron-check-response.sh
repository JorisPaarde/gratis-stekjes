#!/usr/bin/env bash
# Self-test: HTTP 200 met HTML of ongeldige JSON telt als mislukt; geldige JSON + 200 is ok.
# Spiegel van de check in .github/workflows/cron.yml (ping).
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
CRON_YML="$ROOT/.github/workflows/cron.yml"

grep -q 'geen geldige JSON (mogelijk Imunify-wachtpagina)' "$CRON_YML"
grep -q 'One moment, please' "$CRON_YML"
# Na een ongeldig lichaam moet de stap stoppen, niet alleen de eerste 400 tekens loggen.
python3 - <<'PY' "$CRON_YML"
import re, sys
text = open(sys.argv[1]).read()
# De faaltak moet exit 1 doen ná de JSON-check, vóór de verkorte logregel.
m = re.search(
    r"if ! jq -e 'type == \"object\"' /tmp/cron\.txt.*?exit 1.*?jq -c '\{ok, version, unverified_deletions",
    text,
    re.S,
)
if not m:
    sys.exit("cron.yml mist de faaltak (ongeldige JSON → exit 1) vóór het loggen.")
print("cron.yml: faaltak aanwezig")
PY

check() {
  local code="$1" file="$2" label="${3:-cron}"
  if [ "$code" = "000" ] || [ "$code" = "404" ] || [ "$code" = "502" ] || [ "$code" = "503" ]; then
    echo "${label}: site nog niet bereikbaar of endpoint ontbreekt — ok voor nu."
    return 0
  fi
  if ! command -v jq >/dev/null 2>&1; then
    echo "${label}: jq ontbreekt — kan antwoord niet controleren."
    return 1
  fi
  if ! jq -e 'type == "object"' "$file" >/dev/null 2>&1; then
    echo "${label}: geen geldige JSON (mogelijk Imunify-wachtpagina) — mislukt."
    head -c 400 "$file" || true
    echo
    return 1
  fi
  jq -c '{ok, version, unverified_deletions: (.jobs.unverified_deletions // null), activation_reminders: (.jobs.activation_reminders // null)}' "$file"
  [ "$code" = "200" ]
}

WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT

json_ok="$WORK/ok.json"
cat > "$json_ok" <<'JSON'
{"ok":true,"version":"0.90.6","jobs":{"unverified_deletions":{"enabled":true,"dry_run":false,"onbevestigd_actief":7,"op_dag_7":1,"sent":0,"purged":0},"activation_reminders":{"enabled":false}}}
JSON

html="$WORK/imunify.html"
printf '%s\n' '<html><head><title>One moment, please…</title></head><body>One moment, please…</body></html>' > "$html"

empty="$WORK/empty.txt"
: > "$empty"

expect_ok() {
  local name="$1"
  shift
  if ! check "$@"; then
    echo "FAIL: $name zou moeten slagen" >&2
    exit 1
  fi
  echo "ok: $name"
}

expect_fail() {
  local name="$1"
  shift
  if check "$@"; then
    echo "FAIL: $name zou moeten mislukken" >&2
    exit 1
  fi
  echo "ok: $name"
}

expect_ok "200 + JSON" 200 "$json_ok" t
expect_fail "200 + Imunify-HTML" 200 "$html" t
expect_fail "200 + lege body" 200 "$empty" t
expect_fail "403 + JSON" 403 "$json_ok" t
expect_ok "000 onbereikbaar" 000 "$html" t
expect_ok "502 bad gateway" 502 "$html" t
expect_ok "503 unavailable" 503 "$empty" t
expect_ok "404 ontbreekt" 404 "$empty" t

echo "test-cron-check-response: alle scenario's ok"
