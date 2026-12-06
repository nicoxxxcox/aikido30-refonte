#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

wp() {
  docker compose exec -T cli wp "$@"
}

echo "→ Installation des extensions de développement..."
docker compose up -d
wp plugin install \
  seo-by-rank-math \
  fluentform \
  secure-custom-fields \
  query-monitor \
  --activate

echo
wp plugin list
