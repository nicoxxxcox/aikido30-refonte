# 01 — Arborescence & contenus

---

## 1. Arborescence cible

```
/                                   Accueil
├── /decouvrir/                     Hub « Découvrir l'aïkido »
│   ├── /decouvrir/aikido/          Aïkido (ados / adultes)
│   ├── /decouvrir/aikido-jeunes/   Aïkido jeunes (6–13 ans)
│   ├── /decouvrir/aikiself/        Aïkiself (self-défense)
│   ├── /decouvrir/aikisante/       Aïkisanté
│   ├── /decouvrir/ludoken/         Ludoken
│   └── /decouvrir/kenjutsu-iaido/  Kenjutsu / Iaido
├── /clubs/                         Hub « Les clubs »
│   ├── /clubs/poulx/
│   └── /clubs/saint-gervasy/
├── /inscription/                   Tarifs, documents, formulaire, paiement
├── /agenda/                        Tous les événements à venir
│   └── /agenda/{slug}/             Fiche événement
├── /actualites/                    Blog (page des articles)
│   ├── /actualites/page/2/         Pagination classique
│   └── /categorie/{slug}/          Archives par catégorie
├── /{slug-article}/                Article (URL conservée, sans /actualites/)
├── /galerie/                       Photos par saison / par club
├── /a-propos/                      Le collectif aikido30, histoire, enseignants
├── /contact/                       Formulaire, téléphone, email, plan
├── /mentions-legales/
├── /confidentialite/
├── /accessibilite/
└── /plan-du-site/                  Généré (optionnel)
```

**Règle importante :** les 201 articles conservent leur URL actuelle `/{slug}/`. Seule la page de listing passe de `/blog/` à `/actualites/` (301). On évite ainsi 200 redirections inutiles.

---

## 2. Navigation

### Header (6 entrées + 1 CTA)

| Ordre | Libellé | Cible |
|---|---|---|
| 1 | Découvrir | `/decouvrir/` (menu déroulant : 6 disciplines) |
| 2 | Clubs | `/clubs/` (menu déroulant : 2 villes) |
| 3 | Agenda | `/agenda/` |
| 4 | Actualités | `/actualites/` |
| 5 | Galerie | `/galerie/` |
| 6 | Contact | `/contact/` |
| — | **S'inscrire** (bouton rouge) | `/inscription/` |

- Header sticky, hauteur 72 px desktop / 64 px mobile, fond blanc, ombre légère au scroll.
- Mobile : bouton menu plein écran, CTA « S'inscrire » toujours visible, numéro de téléphone cliquable.
- Le lien actif est souligné (pas seulement coloré) pour l'accessibilité.

### Footer (4 colonnes)

1. **aikido30** + baseline + logo + réseaux (Facebook, Instagram, YouTube).
2. **Les clubs** : 2 villes.
3. **Pratiquer** : 6 disciplines + Inscription + Tarifs.
4. **Infos** : Agenda, Actualités, Galerie, Contact, Newsletter.
5. **Barre légale** : mentions légales · confidentialité · accessibilité · plan du site · © aikido30.

---

## 3. Modèle de contenu

| Type | Usage | Volume | Édition |
|---|---|---|---|
| `page` | Accueil, hubs, disciplines, clubs, inscription, à propos, contact, légal | ~20 | Éditeur |
| `post` | Actualités, résultats, vie des clubs | 201 conservés | Éditeur |
| `evenement` (CPT) | Stages, forums, interclubs, compétitions | ~20/an | Éditeur |
| Médias | Photos, affiches, PDF | — | Éditeur |

### Taxonomies

| Taxonomie | Valeurs |
|---|---|
| `categorie` (articles) | Actualités, Résultats, Vie des clubs, Stages |
| `type_evenement` | Stage, Forum, Interclub, Compétition, Vie du club |
| `public` | Jeunes, Ados, Adultes, Tous |

### Champs de l'événement (`evenement`)

| Champ | Type | Obligatoire |
|---|---|---|
| `date_debut` | date + heure | oui |
| `date_fin` | date + heure | non |
| `club_organisateur` | relation page club | non |
| `lieu` | texte + adresse | oui |
| `tarif` | texte | non |
| `public` | taxonomie | non |
| `inscription_url` | URL | non |
| `affiche` | PDF / image | non |
| `statut` | normal / complet / annulé / reporté | oui |

Tri automatique par `date_debut` croissante ; les événements passés basculent automatiquement en archive.

---

## 4. Spec page par page

### 4.1 Accueil `/`

**Objectif :** comprendre en 5 secondes, trouver son club en 1 clic, s'inscrire.

| Bloc | Contenu |
|---|---|
| Hero | Photo de pratique plein cadre, H1 « L'aïkido dans le Gard », sous-titre, 2 CTA (Trouver mon club / S'inscrire), bandeau 3 chiffres (2 clubs · 6 disciplines · 1er cours offert) |
| Qu'est-ce que l'aïkido ? | 3 piliers (accessible, non violent, art de vivre) + 1 photo |
| Nos disciplines | 6 cartes avec photo, âge, lien |
| Trouvez votre club | Carte du Gard + 2 cartes ville (dojo, jours, lien) |
| Prochains rendez-vous | 3 événements + lien Agenda |
| Le collectif | 1 photo + 3 lignes + lien À propos |
| Actualités | 3 derniers articles |
| Bandeau CTA | « Premier cours offert — on vous attend » + bouton Inscription |
| Footer | Contact, newsletter, légal |

- **H1 :** « L'aïkido dans le Gard »
- **Title :** `Aïkido dans le Gard — clubs, cours et stages | aikido30`
- **Meta :** `Clubs d'aïkido à Poulx et Saint-Gervasy. Cours jeunes et adultes, self-défense, stages. Premier cours offert.`

### 4.2 Hub Découvrir `/decouvrir/`

**Objectif :** orienter selon l'âge et l'envie, pas selon le jargon.
- Intro courte + 6 cartes disciplines (photo, public, 2 lignes, CTA).
- Bloc « Quel cours pour moi ? » : 3 profils (enfant, ado/adulte, self-défense) → liens.
- FAQ (5 questions : débuter, âge, tenue, rythme, certificat).
- CTA inscription.

### 4.3 Pages disciplines (6)

Template commun : `page-discipline.html`

| Zone | Contenu |
|---|---|
| Hero | Titre, accroche, photo, public, CTA « Voir les clubs » |
| Pour qui ? | Âge, condition physique, prérequis |
| Concrètement | Déroulé d'un cours, ce qu'on apprend |
| Où pratiquer | Clubs concernés (cartes) |
| Tarifs | Fourchette + lien Inscription |
| FAQ | 3–4 questions |
| CTA | « Essayer un cours » |

Titles types : `Aïkido adultes dans le Gard | aikido30`, `Ludoken : le sabre en mousse | aikido30`.

### 4.4 Hub Clubs `/clubs/`

- Carte interactive du Gard (Leaflet + OpenStreetMap, pas de Google Maps : RGPD + perf).
- 2 cartes clubs : ville, dojo, adresse, jours, public, CTA fiche.
- Filtre simple (ville, public) en CSS/JS léger ou sans JS (ancres).
- Bloc « Vous ne trouvez pas ? » → contact.

### 4.5 Fiche club (2)

Template : `page-club.html`

| Zone | Contenu |
|---|---|
| Hero | H1 « Aïkido à {ville} », photo, adresse, CTA S'inscrire |
| Infos pratiques | Dojo, adresse, accès, parking, transports, plan |
| Horaires | **Tableau** : jour · heure · cours · public · enseignant |
| Tarifs | Tableau : cours · âge · prix · facilités (3 chèques, Pass'Sport, ANCV) |
| Enseignants | Photo, nom, grade, diplôme, spécialités |
| Le club | Histoire, ambiance, interclubs |
| S'inscrire | 3 étapes + bouton formulaire pré-rempli (club) |
| Actualités du club | 3 articles filtrés |
| Autres clubs | 3 liens |

**Données à récupérer pour chaque club :** adresse exacte, GPS, jours/heures 2026-2027, tarifs, enseignants, email/téléphone dédié, photo.

### 4.6 Inscription `/inscription/`

Voir `04-inscription-paiement-rgpd.md`. Structure :
1. « Comment s'inscrire » en 3 étapes.
2. Tableau des tarifs par club et par cours.
3. Documents à préparer (certificat médical ou QS-SPORT, attestation, paiement).
4. Formulaire de pré-inscription (multi-étapes).
5. Paiement en ligne + options hors ligne.
6. FAQ.
7. Contact.

### 4.7 Agenda `/agenda/`

- Filtres : type, public, club, mois (sans rechargement si possible, sinon liens).
- Liste groupée par mois, cartes compactes (date, titre, lieu, public, tarif).
- Vue « ce week-end » / « ce mois-ci ».
- Fiche événement : dates, horaires, lieu + plan, tarif, inscription, affiche PDF, ajout au calendrier (.ics), événements liés.

### 4.8 Actualités `/actualites/`

- 12 articles par page, pagination numérotée réelle (`/actualites/page/2/`).
- Filtre par catégorie.
- Article : titre, date, auteur (aikido30), image, contenu, galerie, événements liés, articles liés, partage.
- Catégories : Actualités, Résultats, Vie des clubs, Stages.

### 4.9 Galerie `/galerie/`

- Albums par saison (2026-2027, 2025-2026…) ou par club.
- Bloc galerie natif + lightbox native.
- Images WebP, `alt` renseigné, lazy-loading.
- Crédits photo si nécessaire.

### 4.10 À propos `/a-propos/`

- Histoire : ex-comité départemental → Aikido30 → collectif aikido30.
- Le rôle du collectif (fédérer, interclubs, stages).
- Les enseignants (6 profils).
- Les partenaires / affiliations (FFAAA, Ligue Occitanie).
- Chiffres clés.
- Ancienne page `/aikido3-0/` absorbée ici.

### 4.11 Contact `/contact/`

- Formulaire (nom, email, téléphone, sujet, message, consentement).
- Téléphone cliquable `tel:+33672786310`.
- Email `mailto:aikido30@aikido30.fr`.
- Adresse postale du siège.
- Plan.
- Horaires de réponse.
- Lien vers l'inscription.

### 4.12 Pages légales

- Mentions légales (éditeur, hébergeur, propriété intellectuelle, crédits).
- Politique de confidentialité (données, finalités, durées, sous-traitants, droits).
- Accessibilité (déclaration, niveau visé RGAA AA, contact).
- Plan du site (généré).

---

## 5. Templates de thème (10)

| Template | Fichier | Usage |
|---|---|---|
| Accueil | `front-page.html` | `/` |
| Page standard | `page.html` | Légal, contact, à propos |
| Page club | `page-club.html` | 2 fiches |
| Page discipline | `page-discipline.html` | 6 fiches |
| Article | `single.html` | 201 articles |
| Archive blog | `archive.html` | `/actualites/`, catégories |
| Événement | `single-evenement.html` | Fiche agenda |
| Archive agenda | `archive-evenement.html` | `/agenda/` |
| 404 | `404.html` | — |
| Recherche | `search.html` | — |

> Les templates « club » et « discipline » peuvent être des variantes de `page.html` avec des patterns imposés, pour rester simple à maintenir.

---

## 6. Patterns réutilisables (~15)

`hero-accueil`, `hero-page`, `grille-disciplines`, `grille-clubs`, `carte-club`, `horaires-table`, `tarifs-table`, `prochains-evenements`, `dernieres-actualites`, `bandeau-cta`, `enseignants`, `faq`, `encart-inscription`, `fil-ariane`, `coordonnees`.

Chaque pattern est verrouillé dans le thème pour garantir la cohérence, mais le client peut modifier les textes et les images.

---

## 7. Ce qu'on garde, ce qu'on transforme, ce qu'on supprime

| Contenu actuel | Sort |
|---|---|
| `/aikido/`, `/aikiself/`, `/aikisante/`, `/le-ludoken/` | Transformés en pages `/decouvrir/...` (301) |
| `/iaido/` (404) | Devient `/decouvrir/kenjutsu-iaido/` |
| `/poulx/` | `/clubs/poulx/` | 301 | |
| `/saint-gervasy/` | `/clubs/saint-gervasy/` | 301 | |
| `/aikido-domitia/` | `/clubs/` | 301 | Club hors périmètre |
| `/nimes-1/`, `/nimes-2/`, `/nimes/` | `/clubs/` | 301 | Clubs hors périmètre |
| `/tarascon-beaucaire/`, `/le-vigan/` | `/clubs/` | 301 | Clubs hors périmètre |
| `/gigean/`, `/valleraugue/` (si URL) | `/clubs/` | 301 | Clubs hors périmètre |
| `/clubs/` | Conservé (2 clubs) | — | Hub + fiches Poulx et Saint-Gervasy |
| `/aikido3-0/`, `/arts-martiaux-des-garrigues/` | Absorbés dans `/a-propos/` |
| `/blog/` | Devient `/actualites/` (301) |
| Articles (201) | Conservés à l'identique, même URL |
| `/calendrier/` | Devient `/agenda/` (301) |
| `/photos/` | Devient `/galerie/` (301) |
| `/contact/` | Conservé, reconstruit |
| `/videos/`, `/videosa30/` | Fusionnés dans `/galerie/` |
| `/passage-de-grades-kyu-poulx/` | Devient un article ou `/clubs/poulx/` |
| JAPANDO (10 URL) | **Supprimés** (410/301, voir fichier 05) |
| Pages techniques WP Event Manager (5) | **Supprimées** (410) |
| `/aikibaby/` (404) | À trancher avec le client |

---

## 8. Règles éditoriales

- **Ton** : direct, chaleureux, sans jargon japonais non expliqué.
- **Longueur** : 300–600 mots par page ; 150–300 mots par article court.
- **Un H1 par page**, hiérarchie H2/H3 stricte.
- **Chaque image a un `alt`** descriptif et utile.
- **Chaque page a une meta description** de 150–160 caractères.
- **Dates en clair** : « dimanche 29 novembre 2026 ».
- **Toujours un CTA** en fin de page (club, inscription ou contact).
- **Pas de PDF comme seul contenu** : les horaires et tarifs sont en HTML, le PDF est un complément.
