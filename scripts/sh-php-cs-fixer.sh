#!/usr/bin/env sh
# Aplica PHP CS Fixer vía el script Composer `cs:fix`.
# Dry-run (como CI): composer cs  |  Gate completo: sh scripts/sh-ci-checks.sh
# Uso: sh scripts/sh-php-cs-fixer.sh
set -e
cd "$(dirname "$0")/.."
composer cs:fix -- "$@"
