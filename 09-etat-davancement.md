# État d'avancement — refonte aikido30.fr

**Dernière mise à jour : 06/12/2026**
Dépôt : <https://github.com/nicoxxxcox/aikido30-refonte>

---

## 1. Objectif

Poursuivre la refonte du site **aikido30.fr** sur le thème bloc natif `aikido30`, sans page builder :
moderniser le design, la typographie et les composants, puis versionner et publier le projet.

---

## 2. Périmètre

- Deux disciplines seulement : **Aïkido** et **Aïkido jeunes**.
- Marque unique **aikido30** ; clubs **Poulx** et **Saint-Gervasy** uniquement.
- Aucune dépendance à Elementor ni à un page builder.
- Pas de dépendance externe pour les polices (auto-hébergement).

### Exigences fonctionnelles

- Design moderne : refonte visuelle, bandeau défilant, paddings et boutons affinés.
- Typographie de titre originale, distincte d'Archivo.
- Dates d'événements via calendrier natif.
- Catégories et étiquettes visibles sur le front.
- Logo officiel : `https://www.aikido30.fr/wp-content/uploads/2023/08/logo-aikido30.png`.

---

## 3. Décisions

### Direction visuelle 2027

| Token | Valeur |
|---|---|
| Encre | `#0B0B10` |
| Papier | `#FBFAF7` |
| Washi | `#F3F1EA` |
| Rouge | `#E11D2E` |

Coins arrondis, ombres douces, boutons et pastilles en pilule.

### Typographie

- Titres : **Fraunces** (serif variable 400–700, auto-hébergée).
- Corps : **Inter**.
- Interface : **Archivo**.

### Composants

- En-tête flottant en verre : transparent sur le hero, compact au défilement.
- Bandeau défilant : ruban washi clair, kanji rouges, séparateurs losanges, fondus latéraux,
  58 s, pause au survol.
- Padding des cartes Cover normalisé via `--ds-cover-pad` (environ 24 px) et
  `box-sizing: border-box` sur les conteneurs internes.
- Overlay des cartes : `.wp-block-cover__background` sans padding, `border-radius: inherit`.
- Les deux tuiles disciplines utilisent `card-grid--2`.
- Disciplines supprimées définitivement (URL en 404, pas de redirection).

### Dépôt

- Git initialisé à la racine du projet.
- `dev/.gitignore` exclut `.env`, uploads, extensions, langues et thèmes tiers.
- Push configuré en SSH avec la clé dédiée `~/.ssh/id_ed25519_aikido30`.

---

## 4. État des travaux

### Terminé

- Nettoyage des disciplines supprimées : pages, menus, tuiles, horaires, tarifs, inscription,
  enseignants, seed, crédits.
- Accroches « six disciplines » remplacées par « deux disciplines » partout.
- Refonte complète de `assets/css/design.css` : header flottant, cartes arrondies, reliefs,
  boutons pilule, footer arrondi, article centré, tables et FAQ modernisées.
- Typographie Fraunces intégrée : `assets/fonts/fraunces-latin.woff2`, `theme.json`, `style.css`,
  `design.css`, crédits.
- Corrections : boutons `.club-card` sans débordement, `box-sizing` global des
  `.wp-block-button__link`, paddings des blocs Cover, hero débarrassé de `.hero::after`.
- Bandeau défilant redessiné (`.marquee`, `.marquee__track`, `.marquee__kanji`).
- Galerie page 9 restaurée avec 5 images (attachments 133–137) en mosaïque.
- Version du thème `0.5.0`.
- Tests : PHP lint OK, `debug.log` vide, CSS équilibré, pages principales en 200.
- Dépôt Git initialisé, 78 fichiers commités dans `fd8684e feat(theme): refonte du site aikido30`.
- Branche `main` poussée sur `origin`, remote SSH opérationnel, dépôt public accessible.

### En cours

- Aucun chantier actif.

### Bloqué

| Point | Raison |
|---|---|
| HelloAsso réel | Identifiants API manquants, HTTPS requis |
| Photos définitives des clubs | Visuels et droit à l'image non fournis |
| Tarifs et champs légaux | Tarifs de démonstration, hébergeur et SIREN à valider |

---

## 5. Prochaines étapes

1. Débloquer les points en attente selon les éléments fournis par le client.
2. Si demandé : redirections 301 des anciennes URL disciplines vers `/decouvrir/`.
3. Si demandé : favicon/site icon, variante du logo sans tuile rouge, ou logo haute résolution.
4. Newsletter Brevo, SEO Rank Math/OG/schema, audit accessibilité final.

---

## 6. Fichiers clés

| Fichier | Rôle |
|---|---|
| `dev/wp-content/themes/aikido30/assets/css/design.css` | Refonte complète : tokens, header, hero, cartes, marquee, cover, responsive |
| `dev/wp-content/themes/aikido30/theme.json` | Palette, familles Fraunces/Inter/Archivo, styles de blocs |
| `dev/wp-content/themes/aikido30/patterns/marquee.php` | Contenu du bandeau défilant |
| `dev/wp-content/themes/aikido30/patterns/clubs-grid.php` | Cartes clubs et bouton « Voir le club » |
| `dev/wp-content/themes/aikido30/patterns/hero-home.php` | Hero accueil, compteur 02 disciplines |
| `dev/wp-content/themes/aikido30/patterns/disciplines-grid.php` | Deux tuiles disciplines |
| `dev/wp-content/themes/aikido30/parts/header.html` | Navigation limitée aux deux disciplines |
| `dev/wp-content/themes/aikido30/templates/single.html` | Article centré, étiquettes |
| `dev/wp-content/themes/aikido30/templates/single-evenement.html` | Événement centré, date compacte |
| `dev/wp-content/mu-plugins/aikido30-core.php` | CPT agenda, métabox, taxonomies, blocs |
| `dev/wp-content/mu-plugins/aikido30-inscription.php` | Catalogue d'inscription sans Aïkiself |
| `dev/scripts/seed-content.php` | Seed sans disciplines supprimées, galerie, logo |
| `dev/.gitignore` | Exclusions Git (secrets, médias, extensions, thèmes tiers) |
| `dev/Makefile` | Commandes `make wp`, `make seed`, `make up` |
| `dev/wp-content/themes/aikido30/README.md` | Doc structure, polices, partis pris |

---

## 7. Contexte technique

### Environnement local

- Site : `http://localhost:8080` — admin `admin` / `admin_local`
- Mailpit : `8025` · phpMyAdmin : `8081` · MySQL : `3307`

### Commandes (depuis `dev/`)

- `make wp CMD="..."` — WP-CLI
- `make seed` — réinstalle le contenu (`A30_FORCE_SEED=1` pour forcer)
- `make up` — démarre les conteneurs

### Points d'attention

- Le contenu de l'accueil (ID 4), de `/decouvrir/` (ID 5), de la galerie (ID 9), etc. est stocké
  en base : modifier les patterns ne suffit pas toujours, il faut mettre à jour `post_content`.
- IDs utiles : accueil 4, découvrir 5, inscription 7, galerie 9, à propos 11, Poulx 22,
  navigation 31, article horaires 60.
- Images de galerie : attachments 133–137.
- PHP n'est pas installé sur l'hôte ; utiliser `docker compose exec -T cli php -l`.
- Captures : `~/.cache/ms-playwright/chromium-1255/chrome-linux64/chrome --headless`.
- Après modification de `theme.json` : `docker compose exec -T cli wp cache flush` +
  `wp transient delete --all`.
- `--ds-cover-pad: clamp(1.1rem, 1.8vw, 1.5rem)` pilote le padding des cartes
  disciplines/clubs.
- Fraunces est exposée via `font-family: var(--ds-display)` ; `--ds-font` reste Archivo pour
  l'interface.
- Dépôt Git à la racine `~/Projets/aikido30-refonte` ; `main` suit `origin/main` ;
  `core.sshCommand` local pointe vers `~/.ssh/id_ed25519_aikido30`.
