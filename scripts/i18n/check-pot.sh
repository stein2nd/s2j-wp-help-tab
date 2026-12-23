#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$ROOT"

DOMAIN="s2j-wp-help-tab"
POT="languages/${DOMAIN}.pot"

if [[ ! -f "$POT" ]]; then
  echo "missing ${POT}" >&2
  exit 1
fi

TMP="$(mktemp)"
trap 'rm -f "$TMP"' EXIT

php scripts/i18n/extract-msgids.php >"$TMP.sorted"
sort -u "$TMP.sorted" -o "$TMP.sorted"

php scripts/i18n/extract-msgids-from-pot.php "$POT" | sort -u >"$TMP.pot"

if ! diff -u "$TMP.sorted" "$TMP.pot"; then
  echo "languages/${DOMAIN}.pot is out of sync with src/ msgids. Run: composer i18n:pot" >&2
  exit 1
fi

echo "i18n: ${DOMAIN}.pot is in sync"