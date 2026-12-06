# 05 — Migration, redirections & lancement

---

## 1. Principes

1. **Ne jamais casser une URL qui reçoit du trafic ou des backlinks.**
2. **301** quand il existe une page équivalente ; **410** quand le contenu est définitivement supprimé.
3. **Une seule redirection par ancienne URL** (pas de chaîne 301 → 301).
4. **Tester chaque règle** avec `curl -I` avant et après la mise en ligne.
5. **Conserver les URLs des 201 articles** : même permalien `/{slug}/`.
6. **Surveiller les 404** pendant 90 jours après le lancement.

---

## 2. Tableau des redirections — pages

| Ancienne URL | Nouvelle URL | Code | Note |
|---|---|---|---|
| `/` | `/` | — | Inchangé |
| `/disciplines/` | `/decouvrir/` | 301 | Hub |
| `/aikido/` | `/decouvrir/aikido/` | 301 | Discipline principale |
| `/aikiself/` | `/decouvrir/aikiself/` | 301 | |
| `/aikisante/` | `/decouvrir/aikisante/` | 301 | Page orpheline aujourd'hui |
| `/le-ludoken/` | `/decouvrir/ludoken/` | 301 | |
| `/iaido/` | `/decouvrir/kenjutsu-iaido/` | 301 | Page actuellement en 404 |
| `/kenjutsu/` | `/decouvrir/kenjutsu-iaido/` | 301 | Page actuellement en 404 |
| `/aikibaby/` | `/decouvrir/aikido-jeunes/` | 301 | **À confirmer** (discipline peut-être abandonnée) |
| `/clubs/` | `/clubs/` | — | Enrichi |
| `/poulx/` | `/clubs/poulx/` | 301 | |
| `/saint-gervasy/` | `/clubs/saint-gervasy/` | 301 | |
| `/aikido-domitia/` | `/clubs/` | 301 | Club hors périmètre |
| `/nimes/` | `/clubs/` | 301 | **Remplacer** la redirection actuelle vers un événement |
| `/nimes-1/` | `/clubs/` | 301 | Club hors périmètre (page actuellement en 404) |
| `/nimes-2/` | `/clubs/` | 301 | Club hors périmètre (page actuellement en 404) |
| `/tarascon-beaucaire/` | `/clubs/` | 301 | Club hors périmètre (page actuellement en 404) |
| `/le-vigan/` | `/clubs/` | 301 | Club hors périmètre (page actuellement en 404) |

> Les clubs hors périmètre (Nîmes, Redessan, Tarascon-Beaucaire, Le Vigan) sont redirigés vers `/clubs/`. Gigean et Valleraugue n'avaient pas de page dédiée : aucune redirection nécessaire.
| `/aikido3-0/` | `/a-propos/` | 301 | Marque absorbée |
| `/arts-martiaux-des-garrigues/` | `/a-propos/` | 301 | Entité absorbée |
| `/calendrier/` | `/agenda/` | 301 | |
| `/blog/` | `/actualites/` | 301 | |
| `/photos/` | `/galerie/` | 301 | |
| `/videos/` | `/galerie/` | 301 | Fusion |
| `/videosa30/` | `/galerie/` | 301 | Fusion |
| `/contact/` | `/contact/` | — | Reconstruit |
| `/passage-de-grades-kyu-poulx/` | `/clubs/poulx/` | 301 | Contenu obsolète |
| `/plan-du-site/` | `/plan-du-site/` | — | **Nouvelle page** (n'existe pas aujourd'hui) |

### Pages converties en articles (même URL, aucun 301)

| URL | Devient |
|---|---|
| `/fete-de-laikido-14-juin-2025-a-poulx/` | Article (catégorie Stages) |
| `/fete-de-laikido-13-juin-2026-a-poulx/` | Article (catégorie Stages) |
| `/laureats-du-concours-de-dessins-et-peintures-le-13-juin-2026-a-poulx/` | Article (catégorie Vie des clubs) |
| `/resultats-des-passages-de-grades-juin-2026/` | Article (catégorie Résultats) |

> WordPress conserve l'URL `/{slug}/` lors du changement de type de contenu, car pages et articles partagent le même permalien. Vérifier après migration.

---

## 3. JAPANDO — suppression

| Ancienne URL | Traitement | Code |
|---|---|---|
| `/japando-2/` (hub actuel) | `/actualites/` | 301 |
| `/japando/` (édition 2023) | — | 410 |
| `/japando-2024/` | — | 410 |
| `/le-plan-de-la-japando/` | — | 410 |
| `/programme/` | — | 410 |
| `/exposants/` | — | 410 |
| `/japando-info-billeterie/` | — | 410 |
| `/japando-les-partenaires/` | — | 410 |
| `/concours-cosplay/` | — | 410 |
| `/concours-sumo/` | — | 410 |

**Pourquoi 410 et pas 301 ?** Ces pages n'ont pas d'équivalent et n'ont pas vocation à transmettre de l'autorité. Le 410 indique une suppression définitive et accélère la désindexation. Le hub `/japando-2/` fait exception : il peut encore recevoir des clics depuis les réseaux, on l'envoie vers les actualités.

**À conserver** (ce ne sont pas des pages JAPANDO) :
- La Fête de l'Aïkido (2025, 2026) → articles.
- Les résultats de grades → article.
- Les photos JAPANDO → restent dans la médiathèque, éventuellement dans la galerie « Archives ».

---

## 4. Pages techniques & WordPress

| Ancienne URL | Traitement | Code |
|---|---|---|
| `/event-venues/` | — | 410 |
| `/venue-dashboard/` | — | 410 |
| `/submit-venue-form/` | — | 410 |
| `/event-organizers/` | — | 410 |
| `/organizer-dashboard/` | — | 410 |
| `/submit-organizer-form/` | — | 410 |
| `/elementor-hf/header/` | — | 410 |
| `/elementor-hf/footer/` | — | 410 |
| `/author/nicolas_administrateur/` | — | 410 |
| `/category/uncategorized/` | `/actualites/` | 301 |
| `/wp-sitemap.xml` | `/sitemap_index.xml` | 301 |
| `/wp-sitemap-posts-*.xml` | `/sitemap_index.xml` | 301 |
| `/comments/feed/` | — | 410 |
| `/feed/` | `/feed/` | — |

> L'API REST `/wp-json/` reste accessible pour WordPress, mais `/wp-json/wp/v2/users` est bloqué.

---

## 5. Agenda — migration des événements

Le site actuel utilise WP Event Manager, avec des URL du type `/évènement/{slug}/` (base accentuée).

**Règle :**

```apache
# /évènement/{slug}/ → /agenda/{slug}/
RedirectMatch 301 ^/%C3%A9v%C3%A8nement/(.*)$ /agenda/$1
RedirectMatch 301 ^/évènement/(.*)$ /agenda/$1
```

Les 13 événements existants à migrer :

| Événement | Ancienne URL | Nouvelle URL |
|---|---|---|
| Fête de l'aïkido – 12 juin – St-Gervasy | `/évènement/fete-de-laikido-12-juin-a-st-gervasy/` | `/agenda/fete-de-laikido-12-juin-a-st-gervasy/` |
| Évaluations grades – 27 mai – St-Gervasy | `/évènement/evaluations-grades-27-mai-a-st-gervasy/` | idem |
| Évaluations grades – 24 et 26 mai – Poulx | `/évènement/evaluations-grades-les-24-et-26-mai-a-poulx/` | idem |
| Stage Michel Lapierre – 21 mars – Poulx | `/évènement/stage-michel-lapierre-21-mars-a-poulx/` | idem |
| Stage Michel Lapierre – 20 mars 2027 – Poulx | `/évènement/stage-michel-lapierre-le-20-mars-2027-a-poulx/` | idem |
| Nîmes Urban Trail – 21 février – Nîmes | `/évènement/nimes-urban-trail-le-21-fevrier-a-nimes/` | idem |
| Stage Hélène Doué – 14 février – Nîmes | `/évènement/stage-helene-doue-14-fevrier-a-nimes/` | idem |
| Loto – 30 janvier – St-Gervasy | `/évènement/loto-le-30-janvier-a-st-gervasy/` | idem |
| Cérémonie des grades – 16 janvier – Poulx | `/évènement/ceremonie-des-grades-le-16-janvier-a-poulx/` | idem |
| Évaluation grades – 17 décembre – St-Gervasy | `/évènement/evaluation-grades-17-decembre-a-st-gervasy/` | idem |
| Évaluation grades – 14-16 décembre – Poulx | `/évènement/evaluation-grades-14-16-decembre-a-poulx/` | idem |
| Démo au Téléthon – 5 décembre – St-Gervasy | `/évènement/demo-au-telethon-5-decembre-a-st-gervasy/` | idem |
| Stage Luc Mathevet – 29 novembre – Nîmes | `/évènement/stage-luc-mathevet-le-29-novembre-a-nimes/` | idem |

**Import :** script WP-CLI qui lit les métadonnées WPEM (`_event_start_date`, `_event_end_date`, `_event_location`, etc.) et crée les `evenement` correspondants, avec les bons champs.

---

## 6. Règles génériques (regex)

À placer dans Rank Math Redirections ou dans la configuration serveur, **avant** les règles WordPress :

```apache
# Pagination du blog
^blog/page/([0-9]+)/?$             → /actualites/page/$1/            301

# Catégories (une seule catégorie aujourd'hui : Uncategorized)
^category/uncategorized/?$          → /actualites/                    301
^category/(.*)$                     → /categorie/$1/                  301

# Anciens événements
^%C3%A9v%C3%A8nement/(.*)$          → /agenda/$1                      301
^évènement/(.*)$                    → /agenda/$1                      301

# Sitemap
^wp-sitemap.*\.xml$                 → /sitemap_index.xml              301

# Pièces jointes → article parent (géré par Rank Math, pas de règle manuelle)
# Auteur (un seul compte)
^author/.*$                         → —                               410

# JAPANDO : hub uniquement en 301, le reste en 410 (voir §3)
^japando-2/?$                       → /actualites/                    301
^japando/?$                         → —                               410
^japando-2024/?$                    → —                               410
^le-plan-de-la-japando/?$           → —                               410
^programme/?$                       → —                               410
^exposants/?$                       → —                               410
^japando-info-billeterie/?$         → —                               410
^japando-les-partenaires/?$         → —                               410
^concours-cosplay/?$                → —                               410
^concours-sumo/?$                   → —                               410
```

> Les règles doivent être testées avec et sans slash final, en HTTP et HTTPS.

---

## 7. Migration des contenus

### 7.1 Inventaire

| Contenu | Volume | Action |
|---|---|---|
| Pages | 38 | Réécriture dans les patterns, pas de copier-coller HTML |
| Articles | 201 | Conservation, reclassement, nettoyage |
| Événements | 13 | Import dans le nouveau CPT |
| Médias | 1 160 | Récupération, renommage, `alt`, WebP |
| PDF | ~10 | Allègement, conservation des liens |

### 7.2 Étapes

1. **Export** de la base et des médias depuis la production.
2. **Site de migration** (staging) avec WordPress propre.
3. **Création** des pages avec les patterns et les contenus validés.
4. **Conversion** des pages en articles (Fête, résultats, lauréats).
5. **Reclassement** des articles : catégories réelles, tags supprimés.
6. **Import** des 13 événements + métadonnées.
7. **Médias** : vérifier les URLs, régénérer les miniatures, convertir en WebP, renseigner les `alt`.
8. **Menus** : header, footer, liens légaux.
9. **Redirections** : import du tableau, test unitaire de chaque règle.
10. **Recette** complète (fichier 06).

### 7.3 Règles de reprise

- Ne pas importer le HTML Elementor : reconstruire avec les blocs.
- Corriger les fautes inventoriées (Mohirei → Morihei, etc.).
- Mettre à jour la saison 2026-2027, les tarifs et les horaires.
- Supprimer les mentions obsolètes (« saison 2025/2026 »).
- Vérifier chaque lien sortant (le site Wix d'Aikido Domitia est mort → supprimer).

---

## 8. Médias

- Conserver les URLs `/wp-content/uploads/...` existantes.
- Convertir en **WebP** (et AVIF si l'hébergeur le permet), garder un fallback JPEG si nécessaire.
- Poids cible : hero ≤ 200 Ko, image de contenu ≤ 120 Ko, vignette ≤ 60 Ko.
- Nommer les fichiers lisiblement (`poulx-stage-2026-01.webp`).
- `alt` obligatoire pour toute image porteuse d'information.
- Supprimer les images orphelines après validation.
- Vérifier les droits à l'image (mineurs).

---

## 9. SEO — checklist avant lancement

- [ ] Titles et meta descriptions sur les ~20 pages.
- [ ] Un H1 par page, hiérarchie valide.
- [ ] Sitemap XML généré et soumis.
- [ ] `robots.txt` vérifié (pas de `Disallow: /`).
- [ ] `noindex` sur staging, retiré en production.
- [ ] Canonicals corrects.
- [ ] Schema `SportsClub` + `Event` + `BreadcrumbList`.
- [ ] Open Graph testé (Facebook Sharing Debugger, LinkedIn Post Inspector).
- [ ] Redirections testées (une par une, sans chaîne).
- [ ] 404 personnalisée avec liens utiles.
- [ ] Search Console : propriété conservée, nouveau sitemap soumis.
- [ ] Bing Webmaster : idem.
- [ ] Google Business Profile mis à jour pour chaque club (adresse, horaires, site).
- [ ] Anciens liens internes corrigés (pas de 301 interne).

---

## 10. Checklist de lancement

### J-7

- [ ] Baisse du TTL DNS à 300 s.
- [ ] Sauvegarde complète de l'ancien site.
- [ ] Recette client validée par écrit.
- [ ] Formulaires testés (contact, inscription, paiement).
- [ ] Emails testés (SPF/DKIM/DMARC).
- [ ] Analytics installé et vérifié.

### Jour J

- [ ] Mise en production (fichiers + base + médias).
- [ ] `wp-config.php` de production (debug off, salts neufs).
- [ ] Permaliens vérifiés.
- [ ] SSL actif, redirection HTTP → HTTPS, www.
- [ ] Cache vidé, CDN purgé.
- [ ] `noindex` retiré.
- [ ] Sitemap soumis.
- [ ] Test mobile réel (iOS + Android).
- [ ] Test de paiement réel (petit montant, remboursé).
- [ ] Test de restauration de sauvegarde.

### J+1 à J+30

- [ ] Surveillance des 404 (Search Console + logs).
- [ ] Vérification de l'indexation (site: + URL Inspection).
- [ ] Contrôle des Core Web Vitals.
- [ ] Contrôle des conversions (formulaires, paiements).
- [ ] Corrections des redirections manquantes.
- [ ] Rapport de lancement.

---

## 11. Rollback

Si un problème bloquant survient :

1. Basculer le DNS vers l'ancien site (TTL 300 s).
2. Restaurer la sauvegarde de la base et des fichiers.
3. Conserver la base de production pour analyse.
4. Corriger sur staging, retester, redéployer.
5. Documenter l'incident.

**Aucune suppression définitive de l'ancien site avant J+30.**
