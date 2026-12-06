#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

if [ ! -f .env ]; then
  cp .env.example .env
  sed -i "s/^WP_UID=.*/WP_UID=$(id -u)/" .env
  sed -i "s/^WP_GID=.*/WP_GID=$(id -g)/" .env
  echo "→ .env créé (UID $(id -u), GID $(id -g))"
fi

mkdir -p \
  backups \
  wp-content/themes \
  wp-content/plugins \
  wp-content/mu-plugins \
  wp-content/uploads

touch \
  backups/.gitkeep \
  wp-content/plugins/.gitkeep \
  wp-content/uploads/.gitkeep \
  wp-content/themes/aikido30/assets/icons/.gitkeep

# WordPress (www-data) doit pouvoir écrire dans uploads et installer des extensions.
chmod 777 wp-content/uploads wp-content/plugins
chmod 755 wp-content/themes wp-content/mu-plugins

echo "→ Environnement prêt."
echo "   Lancez : make up && make init"
