# Thème aikido30

Thème bloc (FSE) natif pour le site **aikido30.fr**.

## Structure

```
aikido30/
├── style.css                  En-tête de thème + base historique
├── assets/css/design.css      Direction artistique 2027 (chargée après style.css)
├── assets/js/site.js          En-tête au défilement, bandeau, révélations
├── theme.json                 Couleurs, typographies, espacements, styles de blocs
├── functions.php              Supports, CSS, JS, styles de blocs, lien d'évitement
├── templates/                 Templates de pages (HTML + blocs)
│   ├── front-page.html
│   ├── index.html
│   ├── page.html
│   ├── page-club.html
│   ├── page-discipline.html
│   ├── single.html
│   ├── archive.html
│   ├── single-evenement.html
│   ├── archive-evenement.html
│   ├── search.html
│   └── 404.html
├── parts/
│   ├── header.html
│   └── footer.html
├── patterns/
│   ├── hero-home.php          Hero cinématographique
│   ├── marquee.php            Bandeau japonais défilant
│   ├── piliers.php            Trois piliers
│   ├── disciplines-section.php + disciplines-grid.php
│   ├── clubs-section.php + clubs-grid.php
│   ├── events-section.php, posts-section.php, faq.php
│   └── cta.php
└── assets/
    ├── css/design.css         Refonte visuelle
    ├── js/site.js             Interactions (sans dépendance)
    ├── images/                Photos de démonstration (voir CREDITS.md)
    ├── fonts/                 Fraunces + Archivo + Inter (WOFF2, sous-ensemble latin)
    └── icons/
```

## Design system

Direction : **encre, washi, rouge**. Typographie éditoriale, photographie
traitée en monochrome, lignes fines, larges respirations et touches japonaises
(kanji, enso, bandeau défilant).

Les tokens sont dans `theme.json` :

- **Couleurs** : `ink`, `slate`, `washi`, `white`, `red`, `red-dark`, `sand`, `line`, `success`, `error`, `info`.
- **Typographies** : `fraunces` (titres), `inter` (corps), `archivo` (interface).
- **Tailles** : `display`, `heading-1`, `heading-2`, `heading-3`, `lead`, `base`, `small`, `eyebrow`.
- **Espacements** : `20` à `80`.

La refonte est portée par `assets/css/design.css` (variables `--ds-*`,
composants, responsive, accessibilité). `style.css` reste la base historique
et l'en-tête du thème.

### Points forts

- En-tête flottant en verre dépoli, transparent sur le hero puis compact au
  défilement.
- Hero plein écran, titre éditorial, chiffres clés dans un bandeau en verre.
- Bandeau défilant bilingue (mots japonais + traduction).
- Tuiles de disciplines photographiques arrondies, monochromes, avec kanji.
- Grandes cartes clubs en relief, fiches avec bandeau photo arrondi.
- Agenda en cartes-lignes, bloc date compact et étiquettes en pastilles.
- Articles en grille asymétrique, colonne de lecture centrée.
- Galerie en mosaïque (grand visuel + grille).
- Révélations douces au défilement (`prefers-reduced-motion` respecté).

### Photographies

Douze visuels de démonstration sont dans `assets/images/`. Sources et licence :
`assets/images/CREDITS.md`. Ils sont à remplacer par les photos des clubs et
les autorisations de droit à l'image avant mise en production.

## Polices

Les fichiers WOFF2 sont dans `assets/fonts/` et déclarés dans `theme.json` via `file:./assets/fonts/...`.

Pour remplacer une police :

1. Déposer le fichier WOFF2 dans `assets/fonts/`.
2. Mettre à jour le `fontFace.src` correspondant dans `theme.json`.

## Ajouter un template

1. Créer `templates/mon-template.html`.
2. Déclarer le template dans `theme.json` :

```json
"customTemplates": [
  { "name": "mon-template", "title": "Mon template", "postTypes": ["page"] }
]
```

3. Sélectionner le template dans l'éditeur de page.

## Ajouter un pattern

Créer un fichier dans `patterns/` avec l'en-tête :

```php
<?php
/**
 * Title: Mon pattern
 * Slug: aikido30/mon-pattern
 * Categories: featured
 * Viewport Width: 1400
 */
?>
```

Le pattern est automatiquement disponible dans l'éditeur.

## Événements

Le type de contenu `evenement` et les champs associés sont dans le mu-plugin `wp-content/mu-plugins/aikido30-core.php` (hors thème).

- Archive : `/agenda/`
- Fiche : `/agenda/{slug}/`
- Champs : `date_debut`, `date_fin`, `lieu`, `tarif`, `inscription_url`, `statut`.
- Shortcodes : `[aikido30_evenement_date]`, `[aikido30_evenement_infos]`.

## Menu

Le header utilise le bloc **Navigation**. Tant qu'aucun menu n'est assigné, WordPress affiche la liste des pages.

Pour créer le menu : **Apparence > Éditeur > Navigation**, puis sélectionner le bloc Navigation du header.

## Accessibilité

- Lien d'évitement vers `#wp--skip-link--target`.
- Focus visible.
- Contrastes conformes AA.
- `alt` à renseigner sur chaque image.
- Ne pas supprimer le lien d'évitement ni l'`id` de la balise `<main>`.

## Bonnes pratiques

- Utiliser les **blocs natifs** uniquement.
- Ne pas ajouter de CSS global : privilégier `theme.json`.
- Un seul `h1` par page.
- Toute image doit avoir un `alt`.
- Tester sur mobile (360 px) et au clavier.
