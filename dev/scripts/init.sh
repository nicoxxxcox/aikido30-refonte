#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

if [ ! -f .env ]; then
  ./scripts/setup.sh
fi

set -a
# shellcheck disable=SC1091
. ./.env
set +a

WP_URL="${WP_URL:-http://localhost:8080}"
WP_TITLE="${WP_TITLE:-aikido30}"
WP_TAGLINE="${WP_TAGLINE:-Aïkido dans le Gard}"
WP_ADMIN_USER="${WP_ADMIN_USER:-admin}"
WP_ADMIN_PASSWORD="${WP_ADMIN_PASSWORD:-admin_local}"
WP_ADMIN_EMAIL="${WP_ADMIN_EMAIL:-admin@example.test}"
MAILPIT_PORT="${MAILPIT_PORT:-8025}"
PMA_PORT="${PMA_PORT:-8081}"

wp() {
  docker compose exec -T cli wp "$@"
}

fix_perms() {
  docker compose run --rm --user root --entrypoint chown cli -R "${WP_UID:-1000}:${WP_GID:-1000}" /var/www/html/wp-content >/dev/null
  mkdir -p wp-content/languages wp-content/upgrade
  chmod 777 wp-content/uploads wp-content/plugins wp-content/languages wp-content/upgrade
  chmod 755 wp-content
}

echo "→ Démarrage des conteneurs..."
docker compose up -d

echo "→ Attente de WordPress..."
ready=0
for _ in $(seq 1 60); do
  if docker compose exec -T wordpress test -f /var/www/html/wp-config.php 2>/dev/null; then
    ready=1
    break
  fi
  sleep 2
done
if [ "$ready" -ne 1 ]; then
  echo "✗ WordPress n'a pas démarré. Voir : make logs" >&2
  exit 1
fi

echo "→ Permissions des fichiers..."
fix_perms

echo "→ Attente de la base de données..."
for _ in $(seq 1 60); do
  if wp db check >/dev/null 2>&1; then
    break
  fi
  sleep 2
done

fresh=0
if ! wp core is-installed >/dev/null 2>&1; then
  echo "→ Installation de WordPress..."
  wp core install \
    --url="$WP_URL" \
    --title="$WP_TITLE" \
    --admin_user="$WP_ADMIN_USER" \
    --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" \
    --skip-email >/dev/null
  fresh=1
fi

echo "→ Réglages de base..."
wp option update blogname "$WP_TITLE" >/dev/null
wp option update blogdescription "$WP_TAGLINE" >/dev/null
wp option update timezone_string "Europe/Paris" >/dev/null
wp option update date_format "j F Y" >/dev/null
wp option update time_format 'H\hi' >/dev/null
wp option update start_of_week 1 >/dev/null
wp option update default_comment_status closed >/dev/null
wp option update default_ping_status closed >/dev/null

if ! wp language core install fr_FR --activate >/dev/null 2>&1; then
  echo "  ⚠️  Langue fr_FR non installée (réseau indisponible ?)."
fi
chmod 777 wp-content/languages 2>/dev/null || true

echo "→ Permaliens..."
wp rewrite structure '/%postname%/' >/dev/null

echo "→ Activation du thème aikido30..."
wp theme activate aikido30 >/dev/null

if [ "$fresh" -eq 1 ]; then
  echo "→ Suppression du contenu par défaut..."
  ids=$(wp post list --post_type=post,page --format=ids)
  if [ -n "$ids" ]; then
    # shellcheck disable=SC2086
    wp post delete $ids --force >/dev/null
  fi
fi

page_id() {
  wp post list --post_type=page --name="$1" --format=ids | awk '{print $1}'
}

create_page() {
  local slug="$1"
  local title="$2"
  local parent_slug="${3:-}"
  local id
  id=$(page_id "$slug")
  if [ -n "$id" ]; then
    echo "$id"
    return 0
  fi

  local args=(post create --post_type=page --post_status=publish --post_title="$title" --post_name="$slug" --porcelain)
  if [ -n "$parent_slug" ]; then
    local parent_id
    parent_id=$(page_id "$parent_slug")
    if [ -n "$parent_id" ]; then
      args+=(--post_parent="$parent_id")
    fi
  fi

  wp "${args[@]}"
}

echo "→ Création des pages..."
accueil=$(create_page accueil "Accueil")
create_page decouvrir "Découvrir l'aïkido" >/dev/null
create_page clubs "Les clubs" >/dev/null
create_page inscription "Inscription" >/dev/null
actualites=$(create_page actualites "Actualités")
create_page galerie "Galerie" >/dev/null
create_page contact "Contact" >/dev/null
create_page a-propos "À propos" >/dev/null
create_page mentions-legales "Mentions légales" >/dev/null
create_page confidentialite "Confidentialité" >/dev/null
create_page accessibilite "Accessibilité" >/dev/null

echo "→ Création des disciplines..."
for spec in \
  "aikido|Aïkido" \
  "aikido-jeunes|Aïkido jeunes"
do
  slug="${spec%%|*}"
  title="${spec#*|}"
  id=$(create_page "$slug" "$title" decouvrir)
  wp post meta update "$id" _wp_page_template page-discipline >/dev/null
done

echo "→ Création des clubs..."
for spec in \
  "poulx|Poulx" \
  "saint-gervasy|Saint-Gervasy"
do
  slug="${spec%%|*}"
  title="${spec#*|}"
  id=$(create_page "$slug" "$title" clubs)
  wp post meta update "$id" _wp_page_template page-club >/dev/null
done

# Contenu minimal du hub, uniquement s'il est vide.
clubs_id=$(page_id clubs)
if [ -n "$clubs_id" ] && [ -z "$(wp post get "$clubs_id" --field=post_content)" ]; then
  wp post update "$clubs_id" --post_content='<!-- wp:paragraph --><p>Deux clubs dans le Gard : Poulx et Saint-Gervasy.</p><!-- /wp:paragraph --><!-- wp:list --><ul><li><a href="/clubs/poulx/">Aïkido Poulx</a></li><li><a href="/clubs/saint-gervasy/">Aïkido Saint-Gervasy</a></li></ul><!-- /wp:list -->' >/dev/null
fi

echo "→ Page d'accueil et page des actualités..."
wp option update show_on_front page >/dev/null
wp option update page_on_front "$accueil" >/dev/null
wp option update page_for_posts "$actualites" >/dev/null

echo "→ Contenu éditorial de démonstration..."
wp eval-file /scripts/seed-content.php --user="$WP_ADMIN_USER" >/dev/null

wp rewrite flush >/dev/null 2>&1 || true
wp cache flush >/dev/null 2>&1 || true
wp option update aikido30_seeded 1 >/dev/null

cat <<EOF

✅ WordPress est prêt.

Site         : $WP_URL
Admin        : $WP_URL/wp-admin
Utilisateur  : $WP_ADMIN_USER
Mot de passe : $WP_ADMIN_PASSWORD

Mailpit      : http://localhost:$MAILPIT_PORT
phpMyAdmin   : http://localhost:$PMA_PORT

Thème        : aikido30
Événements   : CPT evenement — archive sur /agenda/

Prochaine étape : construire le menu dans Apparence > Éditeur > Navigation
(le bloc Navigation affiche la liste des pages tant qu'aucun menu n'est assigné).
EOF
