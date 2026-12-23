#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$ROOT"

php scripts/i18n/write-pot.php
echo "wrote languages/s2j-wp-help-tab.pot"