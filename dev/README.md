# Environnement de développement — aikido30

Environnement Docker local pour développer la refonte de **aikido30.fr** :

- WordPress (PHP 8.3 + Apache)
- MariaDB 11.4
- WP-CLI
- Mailpit (capture des emails)
- phpMyAdmin
- Thème bloc `aikido30` déjà amorcé
- CPT `evenement` + champs + shortcodes (mu-plugin)
- Script d'initialisation idempotent

---

## Prérequis

- Docker 24+ et Docker Compose v2
- `make`
- Ports libres : **8080**, **8081**, **8025**, **3307**

---

## Démarrage rapide

```bash
cd dev
make up      # démarre les conteneurs
make init    # installe WordPress, le thème et le contenu de départ
```

Puis :

| Service | URL |
|---|---|
| Site | http://localhost:8080 |
| Admin | http://localhost:8080/wp-admin |
| Mailpit | http://localhost:8025 |
| phpMyAdmin | http://localhost:8081 |

**Identifiants admin** (dans `.env`) :

- utilisateur : `admin`
- mot de passe : `admin_local`

> Ces identifiants sont volontairement faibles : cet environnement est **local uniquement**.

---

## Commandes

| Commande | Effet |
|---|---|
| `make up` | Démarre les conteneurs |
| `make init` | Installe WordPress et importe le contenu de démonstration |
| `make seed` | Réimporte le contenu de démonstration (écrase les pages) |
| `make down` | Arrête les conteneurs (données conservées) |
| `make stop` | Arrête sans supprimer |
| `make restart` | Redémarre |
| `make logs` | Suit les logs WordPress |
| `make status` | État des conteneurs |
| `make shell` | Shell dans le conteneur WordPress |
| `make db` | Shell MySQL |
| `make wp CMD="plugin list"` | Exécute WP-CLI |
| `make plugins` | Installe Rank Math, Fluent Forms, Secure Custom Fields, Query Monitor |
| `make fix-perms` | Corrige les permissions de `wp-content` |
| `make export` | Exporte la base dans `backups/` |
| `make import FILE=backups/db.sql` | Importe une base |
| `make reset` | Réinitialise tout (destructif) |
| `make destroy` | Supprime conteneurs et volumes |
| `make urls` | Affiche les URLs |
| `make help` | Liste les commandes |

Exemples :

```bash
make wp CMD="post list --post_type=evenement"
make wp CMD="plugin list"
make wp CMD="option get blogname"
```

Pour une commande en root (rare) :

```bash
docker compose exec -T --user root cli wp rewrite flush --allow-root
```

---

## Structure

```
dev/
├── docker-compose.yml
├── .env.example
├── Makefile
├── config/
│   └── uploads.ini
├── scripts/
│   ├── setup.sh
│   ├── init.sh
│   ├── seed-content.php
│   └── plugins.sh
├── backups/
└── wp-content/
    ├── themes/aikido30/       ← le thème (versionné)
    ├── mu-plugins/            ← CPT événements + mail local (versionné)
    ├── plugins/               ← extensions tierces (non versionnées)
    └── uploads/               ← médias (non versionnés)
```

Le cœur de WordPress est dans le volume Docker `wordpress_data`. Seul `wp-content` est monté depuis l'hôte : vous éditez le thème et les mu-plugins directement dans votre éditeur.

---

## Développement du thème

Le thème est dans `wp-content/themes/aikido30/`.

- Templates : `templates/*.html`
- Parties : `parts/header.html`, `parts/footer.html`
- Tokens : `theme.json`
- CSS : `style.css` (base) + `assets/css/design.css` (refonte visuelle)
- JS : `assets/js/site.js`
- Patterns : `patterns/*.php`
- Photos : `assets/images/` (crédits dans `CREDITS.md`)
- Bloc dynamique `aikido30/event-date` : date éditoriale des événements dans les boucles (`mu-plugins/aikido30-core.php`)

Voir `wp-content/themes/aikido30/README.md` pour le détail.

### Recharger le CSS

Pas de build : modifiez `style.css`, `assets/css/design.css`, `assets/js/site.js` ou `theme.json`, puis rechargez la page. Si le navigateur cache trop, videz le cache WordPress :

```bash
make wp CMD="cache flush"
```

### Éditeur de site

**Apparence > Éditeur** permet de modifier les templates, les parties et la navigation. Les modifications faites dans l'éditeur sont stockées en base et **surchargent** les fichiers du thème. Pour revenir aux fichiers, utilisez « Réinitialiser » dans l'éditeur.

---

## Contenu de démonstration

`make init` importe automatiquement :

- la page d'accueil complète (hero, piliers, disciplines, clubs, agenda, actualités, CTA) ;
- les hubs Découvrir et Clubs ;
- les deux clubs (Poulx, Saint-Gervasy) avec horaires, tarifs et enseignants ;
- les deux disciplines (aïkido et aïkido jeunes) ;
- la page Inscription, le contact, la galerie, l'à-propos et les pages légales ;
- trois articles et quatre événements ;
- les formulaires de contact, de newsletter et d’inscription.

Pour réimporter après une modification des patterns ou du script :

```bash
make seed
```

> `make seed` écrase le contenu des pages. Les articles et événements existants ne sont pas dupliqués.

### Formulaires

- **Contact** (Fluent Forms, ID 1) : sur `/contact/`. Notification admin + accusé de réception.
- **Newsletter** (Fluent Forms, ID 2) : dans le footer.
- **Inscription** : module natif `[aikido30_inscription]` (mu-plugin `aikido30-inscription.php`).
  - 3 étapes : cours, pratiquant, consentements et paiement.
  - Tarifs calculés depuis le catalogue, responsive, accessible, validation JS + serveur.
  - Emails admin et adhérent, statut de paiement, référence unique.
  - Suivi dans **Inscriptions** (admin), export CSV, méta box de détail.
  - Paiement : **HelloAsso Checkout** configuré dans **Inscriptions > Réglages** (slug, client ID, client secret) + URL de webhook. Liens de paiement par cours en secours. Sans configuration, seul le paiement sur place est proposé.
  - Aucune donnée de santé ni de carte n'est stockée.

### Configurer HelloAsso Checkout (retenu)

1. Dans HelloAsso : **Mon Compte > Intégrations et API**. Créer un client API avec le privilège **Checkout**. L’association doit être vérifiée.
2. Récupérer :
   - le **slug** de l’organisation (dans l’URL `helloasso.com/associations/<slug>`) ;
   - le **client ID** ;
   - le **client secret**.
3. Admin > **Inscriptions > Réglages** : renseigner les trois champs et enregistrer.
4. Copier l’**URL de notification webhook** affichée sur la même page et la coller dans HelloAsso > Mon Compte > Intégrations et API > URL de notification.
5. Vérifier que le site est en **HTTPS** : HelloAsso exige des URLs de retour en HTTPS. En local (`http://localhost`), le checkout réel ne peut pas être finalisé ; tester sur staging/production.
6. Faire un paiement test. Au retour, le plugin vérifie l’intention via l’API, contrôle le montant et l’état du paiement, passe l’inscription en **Payé** et envoie l’email de confirmation.

Les constantes `AIKIDO30_HELLOASSO_ORG_SLUG`, `AIKIDO30_HELLOASSO_CLIENT_ID` et `AIKIDO30_HELLOASSO_CLIENT_SECRET` définies dans `wp-config.php` sont prioritaires sur les champs.

En cas d’échec de l’API HelloAsso, l’inscription est conservée en **En attente**, l’erreur est stockée dans la fiche, et l’adhérent peut régler sur place. Le lien de paiement par cours reste un secours.

**Liens de paiement par cours (secours)** : dans **Inscriptions > Réglages**, coller un lien HelloAsso ou Stripe Payment Link. Le statut reste **En attente** ; le club le passe en **Payé** après réception.

**Stripe (alternative non retenue)** : définir `AIKIDO30_STRIPE_SECRET` dans `wp-config.php` pour activer Stripe Checkout.

```bash
docker compose exec -T --user root cli wp config set AIKIDO30_STRIPE_SECRET 'sk_test_...' --type=constant --allow-root
```

**Sans configuration**, seul le paiement sur place est proposé (3 chèques, espèces, Pass’Sport, ANCV). C’est l’état actuel de l’environnement de démonstration.

### Tester le formulaire

1. Aller sur `/inscription/`.
2. Choisir un club et un cours, remplir les 3 étapes, valider.
3. Vérifier l’entrée dans **Inscriptions** et l’export CSV.
4. Vérifier les deux emails dans Mailpit.
5. Tester un mineur (date de naissance < 18 ans) : le responsable légal devient obligatoire.

## Événements

Le mu-plugin `aikido30-core.php` enregistre :

- CPT `evenement`, archive `/agenda/`, fiche `/agenda/{slug}/`
- Taxonomies `type_evenement`, `public_evenement`, plus les **catégories** et **étiquettes** natives (comme les articles)
- Catégories et étiquettes affichées sur les fiches, l’accueil et les archives (articles et événements)
- Champs `date_debut`, `date_fin`, `lieu`, `tarif`, `inscription_url`, `statut`
- Boîte **Détails de l’événement** dans l’éditeur : dates choisies au calendrier (`datetime-local`), lieu, tarif, statut et lien d’inscription
- Shortcodes `[aikido30_evenement_date]` et `[aikido30_evenement_infos]`

Créer un événement :

1. Admin > **Agenda > Ajouter un événement**
2. Renseigner le titre, le contenu, puis dans **Détails de l’événement** cliquer sur le calendrier pour choisir la date et l’heure de début (et de fin si besoin).
3. Publier.

Les dates sont enregistrées en `Y-m-d H:i:s` (heure du site), quel que soit le format saisi. Le statut est limité à Normal / Complet / Annulé / Reporté.

L'archive n'affiche que les événements à venir, triés par date. Les événements passés restent accessibles par leur URL.

---

## Emails

Tous les emails sont capturés par **Mailpit** : http://localhost:8025.

Le mu-plugin `local-mail.php` configure PHPMailer pour envoyer vers `mailpit:1025` lorsque `WP_ENVIRONMENT_TYPE` vaut `local`.

Pour tester :

```bash
make wp CMD="eval 'wp_mail(\"test@example.test\", \"Test\", \"Bonjour\");'"
```

L'email apparaît dans Mailpit.

---

## Base de données

- Hôte : `127.0.0.1`
- Port : `3307`
- Base : `aikido30`
- Utilisateur : `aikido30`
- Mot de passe : `aikido30_local`

Connexion :

```bash
make db
```

ou avec un client graphique (DBeaver, TablePlus…) sur `127.0.0.1:3307`.

Export / import :

```bash
make export
make import FILE=backups/db-20261123-120000.sql
```

---

## Importer la base de production

```bash
# 1. Sauvegarder la base de production (depuis l'ancien hébergement)
# 2. Placer le fichier dans backups/prod.sql
make import FILE=backups/prod.sql

# 3. Remplacer l'URL de production par l'URL locale
make wp CMD="search-replace 'https://www.aikido30.fr' 'http://localhost:8080' --all-tables --precise"

# 4. Vider le cache
make wp CMD="cache flush"
```

> Si la base de production utilise un préfixe de tables différent, vérifiez `/var/www/html/wp-config.php` via `make shell`.

---

## Réinitialiser

```bash
make reset
```

Supprime la base et le volume WordPress, puis réinstalle. **Toutes les données locales sont perdues.**

Pour tout supprimer :

```bash
make destroy
```

---

## Dépannage

### Port déjà utilisé

Modifier dans `.env` :

```dotenv
WP_PORT=8090
WP_URL=http://localhost:8090
PMA_PORT=8091
MAILPIT_PORT=8026
DB_PORT=3308
```

Puis :

```bash
make down
make up
```

### « Error establishing a database connection »

```bash
make logs
make status
```

La base met quelques secondes à démarrer. Attendre puis :

```bash
make init
```

### Permissions sur les médias

```bash
make fix-perms
```

ou :

```bash
chmod -R 777 wp-content/uploads
```

### Les modifications de `WORDPRESS_CONFIG_EXTRA` ne s'appliquent pas

Les constantes sont lues à chaque chargement depuis l'environnement du conteneur. Après modification de `docker-compose.yml` :

```bash
make down
make up
```

Si le problème persiste, vérifier le contenu chargé :

```bash
docker compose exec -T wordpress php -r 'var_dump(getenv("WORDPRESS_CONFIG_EXTRA"));'
```

### Mailpit ne reçoit rien

Vérifier que `WP_ENVIRONMENT_TYPE` vaut `local` :

```bash
make wp CMD="eval 'var_dump(wp_get_environment_type());'"
```

### Le site affiche une page blanche

```bash
make logs
docker compose exec -T wordpress sh -c 'tail -50 wp-content/debug.log'
```

`WP_DEBUG`, `WP_DEBUG_LOG` et `WP_ENVIRONMENT_TYPE=local` sont déjà activés par `docker-compose.yml`.

---

## Notes

- Cet environnement est **local** : ne pas exposer les ports sur Internet.
- Les mots de passe sont volontairement simples.
- Le cœur de WordPress n'est pas versionné ; seuls le thème et les mu-plugins le sont.
- Les extensions tierces sont installées via `make plugins` et ne sont pas versionnées.
- La production utilisera un hébergement différent (PHP 8.3+, cache serveur, CDN, sauvegardes).
