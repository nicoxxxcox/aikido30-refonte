# Refonte aikido30.fr — dossier de cadrage

**Version 1.0 — 22/11/2026**
Maître d'ouvrage : aikido30 · Refonte complète du site public

---

## 1. Décisions actées

| Sujet | Décision |
|---|---|
| Nature | Refonte complète, pas de simple rafraîchissement |
| Socle | WordPress **le plus natif possible** : thème bloc (FSE), `theme.json`, blocs natifs, **zéro page builder** |
| Graphisme | Rafraîchissement complet de l'identité en ligne |
| Marque | **aikido30** uniquement (Aikido3.0 devient une page « À propos », plus une marque parallèle) |
| Clubs | **2 clubs conservés** : Poulx et Saint-Gervasy (exemple) ; les autres structures sortent du site |
| Édition | Le client met à jour lui-même, régulièrement → back-office simple, rôles, guide, formation |
| JAPANDO | **Supprimé** du site et du menu ; archivage par redirections |
| Inscription | Parcours en ligne complet + **paiement HelloAsso** |
| Périmètre | Site public uniquement (pas d'espace adhérent dans un premier temps) |

---

## 2. Le site cible en une phrase

Un site vitrine associatif rapide et accessible, qui répond en moins de 30 secondes à trois questions — **« qu'est-ce que l'aïkido ? », « où et quand puis-je pratiquer près de chez moi ? », « comment je m'inscris et je paie ? »** — et que le client peut mettre à jour sans développeur.

---

## 3. Socle technique retenu

| Couche | Choix |
|---|---|
| CMS | WordPress 6.x à jour |
| Thème | Thème bloc **custom `aikido30`** (FSE), `theme.json`, 10 templates, ~15 patterns |
| Éditeur | Gutenberg natif, blocs cœur uniquement |
| Champs | Métadonnées natives + **Secure Custom Fields** pour l'agenda |
| Agenda | CPT `evenement` + taxonomies, géré par un mini-plugin maison (~300 lignes) |
| Formulaires | **Fluent Forms** (contact, newsletter) + **module natif aikido30 Inscription** (3 étapes, tarifs, paiement) |
| SEO | **Rank Math** (titles, OG, schema, sitemap, redirections, breadcrumbs) |
| Perf | Cache serveur + **Cloudflare**, Brotli, HTTP/3, WebP/AVIF, zéro jQuery front |
| Sécurité | Hébergement avec WAF + staging, 2FA, durcissement, sauvegardes hors site |
| Analytics | **Matomo sans cookie** ou Plausible |
| Paiement | **HelloAsso Checkout** (retenu) ; Stripe en secours |
| Newsletter | **Brevo**, double opt-in |

**Objectif : 6 à 8 extensions maximum** (contre 15+ aujourd'hui), dont aucune ne charge de CSS/JS inutile sur le front.

---

## 4. Chiffres cibles

| Indicateur | Aujourd'hui | Cible |
|---|---|---|
| Poids CSS + JS | 1 980 Ko / 67 fichiers | **< 200 Ko** |
| Requêtes page d'accueil | ~75 | **< 30** |
| HTML | 190 Ko non compressé | **< 50 Ko compressé** |
| TTFB | 2,5 à 13 s | **< 400 ms** |
| LCP mobile | non mesuré, probablement > 4 s | **< 2,0 s** |
| CLS | non mesuré | **< 0,05** |
| INP | non mesuré | **< 200 ms** |
| Lighthouse mobile | — | **≥ 90 partout** |
| Pages indexables | 38 pages + 201 articles + pages techniques | **~20 pages + articles, zéro page technique** |
| Formulaires fonctionnels | **0** | 2 (contact, inscription) |

---

## 5. Les 5 partis pris structurants

1. **Une seule marque, une seule promesse** : aikido30 = le collectif d'aïkido du Gard. Les clubs sont des portes d'entrée, pas des sites concurrents.
2. **Le parcours d'inscription est le cœur du site** : mis en avant dans le header, sur l'accueil, sur chaque page club et chaque page discipline.
3. **Le contenu local est le moteur SEO** : une page par ville, une page par discipline, un agenda actif, des actualités régulières.
4. **Le natif avant les plugins** : blocs, patterns, `theme.json` et un tout petit plugin métier. Pas d'Elementor, pas de constructeur, pas de surcouche.
5. **Le client est autonome** : back-office en français, un modèle par type de contenu, guide illustré et formation.

---

## 6. Livrables du dossier

| Fichier | Contenu |
|---|---|
| `01-arborescence-contenus.md` | Arborescence complète, spec page par page, modèle de contenu, menus |
| `02-cahier-des-charges-technique.md` | Thème, plugins, hébergement, perf, sécurité, sauvegardes, accessibilité |
| `03-design-system.md` | Identité, palette, typographie, composants, principes photo |
| `04-inscription-paiement-rgpd.md` | Parcours d'inscription, formulaire, paiement, emails, RGPD |
| `05-migration-redirections.md` | Tableau de redirections 301/410, migration des contenus, checklist de lancement |
| `06-planning-recette.md` | Phases, charges, recette, formation, maintenance |
| `07-collecte-contenus.md` | Checklist à remplir par le client (clubs, tarifs, photos, accès) |
| `08-email-client.md` | Email de présentation du dossier au client |
| `09-etat-davancement.md` | État des travaux, décisions, points bloqués et prochaines étapes |

---

## 7. Planning indicatif

| Phase | Durée | Livrable |
|---|---|---|
| 0 — Cadrage | 1 semaine | Ce dossier validé |
| 1 — UX & contenus | 2 semaines | Arborescence validée, inventaire éditorial, textes |
| 2 — Design | 2–3 semaines | Maquettes desktop/mobile, design system, logo |
| 3 — Développement | 4–5 semaines | Thème, CPT, formulaires, paiement |
| 4 — Migration | 2 semaines (parallèle) | Contenus, médias, 301 |
| 5 — Recette | 1 semaine | Perf, accessibilité, sécurité, SEO |
| 6 — Lancement | 1 semaine | Mise en prod, formation, 30 jours de support |

**Total : 10 à 12 semaines**, dont 4 à 5 semaines de développement effectif.

---

## 8. Environnement de développement

Le dossier **`dev/`** contient un environnement Docker complet (WordPress, MariaDB, WP-CLI, Mailpit, phpMyAdmin) avec le thème `aikido30` déjà amorcé et le CPT `evenement`.

```bash
cd dev
make up
make init
```

Voir `dev/README.md` pour les commandes, les URLs et le dépannage.

---

## 9. Points à trancher par le client (bloquants)

1. **HelloAsso ou Stripe** pour l'encaissement (recommandation : HelloAsso).
2. **Aïkibaby** : discipline active ou abandonnée ? (aucune page aujourd'hui)
3. **Clubs retenus** : confirmer Poulx et Saint-Gervasy (les deux clubs d'exemple) et le sort des autres structures.
4. **Tarifs 2026-2027** par club et par cours (pour le formulaire et la page Inscription).
5. **Photo de couverture** : autorisation de droit à l'image des pratiquants (RGPD + droit à l'image).
6. **Reprise de l'historique** : conserve-t-on les 201 actualités et les photos, ou seulement les 2 dernières saisons ?
