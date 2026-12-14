#!/usr/bin/env sh
# Análisis estático PHPStan vía el script Composer `stan`.
# Uso: sh scripts/sh-phpstan.sh
#      sh scripts/sh-phpstan.sh -- src/
set -e
cd "$(dirname "$0")/.."
composer stan -- "$@"
