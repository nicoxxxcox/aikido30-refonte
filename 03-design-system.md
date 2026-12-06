# 03 — Design system & direction artistique

---

## 1. Plateforme de marque

**Nom :** aikido30
**Baseline :** « L'aïkido dans le Gard »
**Mission :** faire découvrir et pratiquer l'aïkido et les disciplines associées, dans un collectif de clubs du Gard.
**Personnalité :** calme, précise, accueillante, ancrée, sans folklore.
**Promesse visiteur :** « Ici, je sais où pratiquer, quand venir, combien ça coûte et comment m'inscrire. »

### Ce qu'on évite

- Les clichés japonisants : torii, cerisiers, calligraphies décoratives en fond, dragons.
- Les photos de stock génériques **non traitées** et les visuels de communication datés.
- Les textes en capitales sur tout, les effets de survol spectaculaires.
- Le rouge en grande surface, hors accent et bandeau d'appel.

### Ce qu'on recherche

- **Minéral et chaleureux** : papier washi, encre profonde, un rouge franc.
- **Éditorial et cinématographique** : grandes photos monochromes, titres très
  affirmés, respirations larges, lignes fines.
- ** Japonais sans folklore** : kanji discrets, bandeau de mots, cercles et
  textures, jamais de décor pittoresque.
- **Précis** : tableaux clairs, informations pratiques au premier plan.
- **Humain** : des visages, des mains, des tatamis, des gens de tous âges.

### Direction retenue (2026)

Un site de dojo contemporain, inspiré des belles maisons d'arts martiaux :
hero plein écran en noir et blanc, titre éditorial avec un bloc rouge, en-tête
transparent qui devient papier au défilement, tuiles de disciplines
photographiques, agenda en lignes, articles en grille asymétrique.

Ce parti pris assume une **photographie traitée en monochrome** (contraste,
grain léger, voile encre) : elle unifie des sources différentes et met l'accent
sur le geste plutôt que sur la couleur. Les visuels actuels sont des
**placeholders Pexels** ; ils seront remplacés par les photos des clubs,
avec autorisation de droit à l'image.

---

## 2. Identité visuelle

### Logo

Le logo actuel est une bannière large (1024×181) difficile à décliner, et le favicon est un PNG 34×43 agrandi.

**À produire :**

| Déclinaison | Usage |
|---|---|
| Logo horizontal (symbole + « aikido30 ») | Header, footer |
| Logo vertical | Supports imprimés, affiches |
| Monogramme (symbole seul) | Favicon, réseaux sociaux, avatar |
| Version monochrome noire | Documents, tampons |
| Version monochrome blanche | Photos sombres |
| Favicon 512×512 | Navigateur, iOS |
| Image de partage 1200×630 | Open Graph |

**Piste de symbole :** un **ensō** (cercle ouvert) tracé au pinceau, contenant un « 30 » discret ou une forme évoquant le mouvement. À éviter : un sabre, un samouraï, un kanji générique.

**Règles :** zone de respiration = hauteur du « a » ; taille minimale 24 px (monogramme) / 120 px (horizontal).

### Favicon

Remplacer le PNG 34×43 par un jeu complet : 32, 180 (Apple), 192, 512, `site.webmanifest`.

---

## 3. Palette

| Rôle | Nom | Hex | Usage | Contraste |
|---|---|---|---|---|
| Texte principal | Encre | `#0E0E10` | Titres, corps | 18,9:1 sur blanc ✅ |
| Texte secondaire | Ardoise | `#4A4A4A` | Légendes, métadonnées | 8,9:1 ✅ |
| Fond principal | Papier | `#FBF8F2` | Fonds de section | — |
| Fond alterné | Washi | `#F2EDE4` | Bandes de section | — |
| Accent | Rouge aikido | `#D2102F` | CTA, liens actifs, soulignements | 5,8:1 sur blanc ✅ |
| Accent hover | Rouge profond | `#9C0A21` | Survol, focus | 9,4:1 ✅ |
| Neutre chaud | Sable | `#D9CDBF` | Bordures, séparateurs | — |
| Bordure | Lin | `#E7E1D8` | Cartes, tableaux | — |
| Succès | Vert | `#1F6B45` | Confirmations | 6,5:1 ✅ |
| Erreur | Rouge | `#B00020` | Erreurs formulaire | 7,3:1 ✅ |
| Information | Bleu encre | `#1B4F72` | Messages neutres | 8,7:1 ✅ |

**Règles :**
- Le rouge est un **accent**, jamais un fond de grande surface (sauf bandeau CTA).
- Jamais de texte rouge sur fond sombre.
- Tous les textes respectent AA (4,5:1), les grands titres 3:1.
- Les états ne sont jamais signalés par la couleur seule (icône + texte).

---

## 4. Typographie

| Usage | Police | Graisses | Source |
|---|---|---|---|
| Titres | **Archivo** | 600, 700 | Google Fonts, auto-hébergée |
| Corps | **Inter** | 400, 500, 600 | Google Fonts, auto-hébergée |

Deux familles maximum, sous-ensemble latin, WOFF2, `font-display: swap`.

### Échelle

| Style | Taille | Interligne | Usage |
|---|---|---|---|
| Hero | `clamp(3.1rem, 8.6vw, 7.6rem)` | 0,92 | Titre d'accueil |
| H1 | `clamp(2.25rem, 5vw, 4.25rem)` | 1,0 | Titre de page / article |
| H2 section | `clamp(2.1rem, 4.4vw, 3.9rem)` | 0,98 | Sections d'accueil |
| H2 page | `clamp(1.6rem, 2.6vw, 2.35rem)` | 1,05 | Sous-sections de contenu |
| H3 | `1.25rem` | 1,3 | Sous-sections, cartes |
| Lead | `1.25rem` | 1,6 | Chapô |
| Corps | `1.0625rem` (17 px) | 1,65 | Texte courant |
| Petit | `0.875rem` | 1,5 | Légendes, mentions |
| Eyebrow | `0.75rem` | 1,4 | Sur-titres, `letter-spacing: .12em`, capitales |

**Détails :** titres en `letter-spacing: -0.04em` à `-0.055em` ; chiffres
tabulaires pour les horaires et tarifs (`font-variant-numeric: tabular-nums`).

> Les slugs de tailles `h1`, `h2`, `h3` de `theme.json` sont devenus
> `heading-1`, `heading-2`, `heading-3` : WordPress transformait `h1` en `h-1`,
> ce qui cassait les variables CSS et réduisait les titres à la taille du corps.

---

## 5. Grille & espacements

- Conteneur : **1200 px** max, gouttières 24 px (desktop), 20 px (mobile).
- Contenu de lecture : **720 px** max.
- Grille 12 colonnes.
- Échelle d'espacement : 4 · 8 · 12 · 16 · 24 · 32 · 48 · 64 · 96 · 128.
- Rythme vertical des sections : 96 px desktop / 56 px mobile.
- Rayons : 0 px (boutons, cartes) ou 2 px — on reste **anguleux et net**, pas de grosses bulles.
- Ombres : une seule, très discrète (`0 1px 2px rgba(20,20,20,.06)`), réservée au header sticky et aux cartes au survol.
- Bordures : 1 px `#E7E1D8`.

### Points de rupture

| Nom | Largeur |
|---|---|
| Mobile | < 600 px |
| Tablette | 600–959 px |
| Desktop | ≥ 960 px |
| Large | ≥ 1280 px |

---

## 6. Composants

### Boutons

| Variante | Fond | Texte | Bordure | Usage |
|---|---|---|---|---|
| Primaire | `#C8102E` | blanc | — | S'inscrire, payer |
| Secondaire | transparent | encre | 1 px encre | Trouver un club |
| Tertiaire | transparent | rouge | — | Liens d'action |
| Sombre | encre | blanc | — | Sur photo |

- Hauteur 48 px (mobile 52 px), padding 20 px, `font-weight: 600`.
- Focus : contour 2 px `#141414` + offset 2 px.
- Pas de dégradé, pas d'ombre portée.

### Cartes

- **Carte club** : photo 4:3, ville en H3, dojo + adresse, jours, lien « Voir le club ».
- **Carte discipline** : photo 4:5, nom, public, 2 lignes, lien.
- **Carte événement** : date en gros (jour + mois), titre, lieu, public, tarif, lien.
- **Carte article** : image 16:9, catégorie, titre, date.

Toutes : fond blanc, bordure 1 px, aucun rayon, survol = bordure encre + décalage 2 px.

### Tableaux (horaires, tarifs)

- En-tête en encre, fond washi.
- Lignes alternées très légères.
- `scope="col"` et `scope="row"`.
- Sur mobile : transformation en liste de cartes (pas de scroll horizontal).
- Chiffres tabulaires, horaires alignés.

### Formulaires

- Label au-dessus, toujours visible.
- Champ 48 px, bordure 1 px, focus rouge + contour.
- Message d'erreur sous le champ, avec icône.
- Aide contextuelle en petit.
- Bouton pleine largeur sur mobile.
- Aucun placeholder utilisé comme label.

### Navigation

- Header blanc, logo à gauche, menu au centre, CTA à droite.
- Lien actif : soulignement 2 px rouge.
- Menu déroulant desktop : panneau blanc, 2 colonnes, photo discrète.
- Mobile : panneau plein écran, items 20 px, CTA fixe en bas.

### Fil d'Ariane

`Accueil › Clubs › Poulx` — petit, gris, toujours présent sauf accueil.

### Bandeau CTA

Fond encre ou photo sombre, titre 32 px, un bouton primaire, une ligne de réassurance (« Premier cours offert · Aucun engagement »).

### Pagination

Boutons carrés 44 px, page active en encre.

### Accordéon FAQ

`<details>/<summary>` natif, chevron, focus visible, aucune bibliothèque JS.

---

## 7. Wireframes

### Accueil

```
┌──────────────────────────────────────────────┐
│ LOGO   Découvrir  Clubs  Agenda  Actus  Contact   [S'INSCRIRE] │
├──────────────────────────────────────────────┤
│                                              │
│   PHOTO PLEIN CADRE (tatami, pratique)       │
│   H1  L'aïkido dans le Gard                  │
│   Chapô 2 lignes                             │
│   [Trouver mon club]  [S'inscrire]           │
│   2 clubs · 6 disciplines · 1er cours offert │
│                                              │
├──────────────────────────────────────────────┤
│  Qu'est-ce que l'aïkido ?                    │
│  [photo]  3 piliers : accessible / non-violent / art de vivre │
├──────────────────────────────────────────────┤
│  Nos disciplines                             │
│  [6 cartes photo]                            │
├──────────────────────────────────────────────┤
│  Trouvez votre club                          │
│  [carte du Gard]  [2 cartes ville]           │
├──────────────────────────────────────────────┤
│  Prochains rendez-vous                       │
│  [3 cartes événement]        → Agenda        │
├──────────────────────────────────────────────┤
│  Actualités                                  │
│  [3 cartes article]          → Toutes        │
├──────────────────────────────────────────────┤
│  BANDEAU  « Premier cours offert »  [S'inscrire] │
├──────────────────────────────────────────────┤
│  FOOTER 4 colonnes + newsletter + légal      │
└──────────────────────────────────────────────┘
```

### Fiche club

```
┌──────────────────────────────────────────────┐
│ Fil d'Ariane                                 │
│ H1  Aïkido à Poulx                           │
│ Chapô + [S'inscrire à Poulx]                 │
│ PHOTO 16:9                                   │
├──────────────────────────────────────────────┤
│  Infos pratiques        │  Plan               │
│  Dojo, adresse, accès   │  [carte]            │
├──────────────────────────────────────────────┤
│  Horaires 2026-2027                          │
│  Lundi   16h30–17h30  Aïkido jeunes  6–13    │
│  Mercredi 18h–19h     Aïkido jeunes  6–13    │
│  ...                                         │
├──────────────────────────────────────────────┤
│  Tarifs                                      │
│  115 €  Aïkido jeunes, 1 cours/semaine       │
│  155 €  Aïkido jeunes, 2–3 cours/semaine     │
│  165 €  Ados/adultes, 2 cours/semaine        │
│  Facilités : 3 chèques · Pass'Sport · ANCV   │
├──────────────────────────────────────────────┤
│  Les enseignants                             │
│  [photo] Serge Grissi, 6e dan, DEJEPS        │
├──────────────────────────────────────────────┤
│  S'inscrire  1 · 2 · 3  [Formulaire]         │
├──────────────────────────────────────────────┤
│  Actualités du club   [3 cartes]             │
│  Autres clubs         [3 liens]              │
└──────────────────────────────────────────────┘
```

### Inscription

```
┌──────────────────────────────────────────────┐
│ H1  Inscription 2026-2027                    │
│ 3 étapes : Choisir · Renseigner · Payer      │
├──────────────────────────────────────────────┤
│  Tarifs par club  [tableau]                  │
├──────────────────────────────────────────────┤
│  Documents à préparer                        │
│  ☐ Certificat médical ou QS-SPORT            │
│  ☐ Photo / attestation                       │
│  ☐ Moyen de paiement                         │
├──────────────────────────────────────────────┤
│  Formulaire (3 étapes)                       │
│  1. Club + cours + tarif                     │
│  2. Identité + contact + consentement        │
│  3. Paiement en ligne ou hors ligne          │
├──────────────────────────────────────────────┤
│  FAQ + contact                               │
└──────────────────────────────────────────────┘
```

---

## 8. Direction photo

- **Vraies photos du club** : entraînements, stages, forums, remises de grades.
- Priorité aux **visages, mains, gestes**, pas aux poses statiques.
- Lumière naturelle, colorimétrie chaude et neutre.
- Recadrages : hero 16:9 ou 3:2, portraits 4:5, cartes 4:3.
- Noir et blanc autorisé pour les pages « À propos » et les archives.
- **Droit à l'image** : autorisation écrite pour les mineurs, mention dans la politique de confidentialité.
- Nommage des fichiers : `poulx-cours-jeunes-2026.webp`, `alt` descriptif.

---

## 9. Motion

- Durées 150–250 ms, `ease-out`.
- Apparition sobre au scroll (opacité + 8 px), désactivée si `prefers-reduced-motion`.
- Aucun carrousel automatique.
- Aucune parallaxe lourde.
- Le menu mobile glisse, ne rebondit pas.

---

## 10. Déclinaisons à livrer

| Livrable | Format |
|---|---|
| Logo horizontal, vertical, monogramme | SVG + PNG |
| Favicon complet | 32, 180, 192, 512, manifest |
| Image Open Graph | 1200×630 |
| Palette | fichier `theme.json` + PDF |
| Typographie | WOFF2 + spécimen |
| Maquettes | Accueil, hub clubs, fiche club, inscription, article, agenda, mobile |
| Composants | Figma ou équivalent, états hover/focus/error |
| Guide d'utilisation | 6–8 pages PDF |
