#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

ARCHIVE="build/wp-help-tab.zip"
rm -f "$ARCHIVE"
mkdir -p build

composer archive --format=zip --dir=build --file=wp-help-tab >/dev/null

FORBIDDEN_DIRS=(
  "tests/"
  "docs/"
  "docs_mod/"
  "build/"
  ".github/"
  "examples/"
  "scripts/"
)

FORBIDDEN_FILES=(
  "phpunit.xml"
  "phpstan.neon"
  "phpcs.xml.dist"
)

LIST="$(unzip -Z1 "$ARCHIVE")"
for dir in "${FORBIDDEN_DIRS[@]}"; do
  if echo "$LIST" | grep -q "^${dir}"; then
    echo "composer archive must not include ${dir}" >&2
    exit 1
  fi
done

for file in "${FORBIDDEN_FILES[@]}"; do
  if echo "$LIST" | grep -qx "${file}"; then
    echo "composer archive must not include ${file}" >&2
    exit 1
  fi
done

if ! echo "$LIST" | grep -q "^src/"; then
  echo "composer archive must include src/" >&2
  exit 1
fi

if ! echo "$LIST" | grep -qE "^languages/s2j-wp-help-tab-ja\.mo$"; then
  echo "composer archive must include languages/s2j-wp-help-tab-ja.mo" >&2
  exit 1
fi

echo "composer archive dist check OK"