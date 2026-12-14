#!/usr/bin/env sh
# Ejecuta PHPUnit vía el script Composer `test` (fuente de verdad en composer.json).
# Uso: sh scripts/sh-test.sh
#      sh scripts/sh-test.sh -- --filter AlthaClientTest
set -e
cd "$(dirname "$0")/.."
composer test -- "$@"
