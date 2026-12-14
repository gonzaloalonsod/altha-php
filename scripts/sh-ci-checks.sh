#!/usr/bin/env sh
# Replica local de .github/workflows/ci.yml (composer check = cs + stan + test).
# Uso: sh scripts/sh-ci-checks.sh
set -e
cd "$(dirname "$0")/.."

export COMPOSER_NO_INTERACTION=1

echo "==> composer check"
composer check

echo ""
echo "All CI checks passed."
