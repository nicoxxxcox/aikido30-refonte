# 02 — Cahier des charges technique

---

## 1. Principes

1. **Natif d'abord** : blocs cœur, `theme.json`, patterns, API WordPress. Aucun constructeur de pages.
2. **Peu d'extensions** : 6 à 8 maximum, toutes utiles sur le front.
3. **Rapide par défaut** : cache serveur, CDN, images modernes, zéro jQuery inutile.
4. **Sécurisé par défaut** : moindre privilège, 2FA, mises à jour maîtrisées, sauvegardes testées.
5. **Éditable** : le client ne doit jamais avoir besoin d'un développeur pour publier un article, un événement ou modifier un horaire. Contribution facile.

---

## 2. Architecture

```
WordPress 6.x
├── Thème bloc custom ........ aikido30 (FSE)
├── mu-plugins ............... aikido30-core (CPT, métas, requêtes, schema)
│                              aikido30-hardening (durcissement)
├── Extensions ............... 6 à 8 (voir §4)
└── Contenus ................. pages, articles, événements, médias
```

### Arborescence du thème

```
aikido30/
├── style.css                  (en-tête de thème uniquement)
├── theme.json                 (couleurs, typo, espacements, styles de blocs)
├── functions.php              (hooks légers, supports, assets)
├── templates/
│   ├── front-page.html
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
│   ├── footer.html
│   └── breadcrumbs.html
├── patterns/
│   ├── hero-accueil.php
│   ├── grille-disciplines.php
│   ├── grille-clubs.php
│   ├── horaires-table.php
│   ├── tarifs-table.php
│   ├── prochains-evenements.php
│   └── ... (15 au total)
├── assets/
│   ├── fonts/                 (WOFF2, 2 familles, sous-ensemble latin)
│   ├── icons/                 (SVG inline)
│   └── css/                   (≤ 8 Ko spécifiques hors theme.json)
└── screenshot.png
```

### `theme.json`

- Version 3.
- Palette limitée à 6 couleurs (voir design system).
- 2 familles de polices, 6 tailles fluides (`clamp()`).
- Échelle d'espacement 4 → 96 px.
- Largeurs : contenu 720 px, large 1100 px, pleine largeur.
- Styles de blocs définis globalement (titres, liens, boutons, tableaux, formulaires).
- **Aucun CSS global lourd** : tout ce qui peut être fait dans `theme.json` y reste.

### mu-plugin `aikido30-core`

- Enregistre le CPT `evenement` et les taxonomies `type_evenement`, `public`.
- Enregistre les métas (`date_debut`, `date_fin`, `lieu`, `tarif`, `inscription_url`, `statut`).
- Tri des événements à venir par `date_debut` (`pre_get_posts` + `query_loop_block_query_vars`).
- Génère le JSON-LD `Event` et `SportsClub` (complément de Rank Math).
- Génère le fichier `.ics` d'un événement.
- Aucune sortie CSS/JS sur le front.

> Objectif : ~300 lignes, lisible, testé, documenté. Pas de dépendance à un constructeur de champs lourd.

---

## 3. Choix du thème

**Thème bloc custom**, pas de thème parent.

| Option | Verdict |
|---|---|
| Thème custom FSE | ✅ Contrôle total du poids, du design et de l'accessibilité |
| Enfant de Twenty Twenty-Five | ⚠️ Plus rapide à démarrer, mais héritage difficile à alléger et design moins distinctif |
| Thème commercial (Astra, Kadence) | ❌ Surcouche de réglages et de CSS, contraire à l'objectif « natif » |
| Elementor | ❌ Supprimé |

---

## 4. Extensions retenues

| # | Extension | Rôle | Front | Pourquoi |
|---|---|---|---|---|
| 1 | **Rank Math** | SEO, OG, schema, sitemap, breadcrumbs, 301 | Léger | Le plus complet, modules désactivables |
| 2 | **Fluent Forms** | Contact, newsletter | Léger, sans dépendance lourde | Anti-spam, emails |
| 2b | **aikido30 Inscription** (mu-plugin) | Inscription, tarifs, paiement, export | Aucun | Module natif, 3 étapes, Stripe/HelloAsso |
| 3 | **Secure Custom Fields** | Champs de l'agenda | Aucun | Interface simple pour le client, données en postmeta |
| 4 | **Solid Security Basic** | 2FA, limite de connexion, durcissement | Aucun | Sécurité sans surcoût |
| 5 | **UpdraftPlus** (ou sauvegarde hébergeur) | Sauvegardes hors site | Aucun | Restauration testable |
| 6 | **Cache** : WP Rocket / LiteSpeed Cache / cache serveur | Page cache, purge | Aucun | Selon hébergement |
| 7 | **Matomo** (ou Plausible) | Analytics sans cookie | ~15 Ko | Mesure d'audience RGPD |
| 8 | **WP Activity Log** (option) | Journal des modifications | Aucun | Traçabilité |

**Supprimés :** Elementor, Essential Addons, Addon Elements, Header Footer Elementor, WP Event Manager, Caldera Forms, thème enfant Hello Elementor.

> Règle : toute nouvelle extension doit être justifiée, testée sur staging et ne pas ajouter plus de 20 Ko de CSS/JS sur le front.

---

## 5. Hébergement

### Critères obligatoires

- PHP **8.3+** (idéalement 8.4), OPcache, MySQL 8 / MariaDB 10.6+.
- HTTP/2 ou HTTP/3, Brotli, TLS 1.3.
- Cache serveur (LiteSpeed, nginx FastCGI ou équivalent) avec purge à la publication.
- **Environnement de staging** en un clic.
- Sauvegardes quotidiennes automatiques + téléchargement hors site.
- WAF, protection anti-DDoS, scan malware.
- SSH + WP-CLI.
- Serveurs en **UE** (RGPD), support francophone.
- Emails transactionnels délivrables (SPF/DKIM/DMARC).

### Options

| Hébergeur | Profil | Remarque |
|---|---|---|
| Infomaniak | Association, UE, managé | Bon compromis, support FR |

**CDN :** Cloudflare gratuit (cache, WAF, Brotli, HTTP/3, Early Hints). DNS chez Cloudflare ou chez l'hébergeur avec proxy.

---

## 6. Budget performance

| Métrique | Cible | Mesure |
|---|---|---|
| HTML | < 50 Ko gzip | DevTools |
| CSS total | < 50 Ko | Network |
| JS total | < 60 Ko | Network |
| Polices | < 100 Ko (2 WOFF2) | Network |
| Images above the fold | < 250 Ko | Network |
| Poids total accueil | < 600 Ko | Network |
| Requêtes | < 30 | Network |
| TTFB | < 400 ms | WebPageTest |
| LCP mobile | < 2,0 s | PageSpeed Insights |
| CLS | < 0,05 | PSI |
| INP | < 200 ms | PSI / CrUX |
| Lighthouse mobile | ≥ 90 perf / 100 a11y / 100 SEO / 100 bonnes pratiques | PSI |

### Règles d'implémentation

- **Aucun jQuery** sur le front (vérifier les extensions).
- **Zéro CSS bloquant** : le CSS du thème est minimal et peut être inliné ; pas de Google Fonts distantes.
- **Polices** : 2 familles max, WOFF2, `font-display: swap`, préchargement du fichier de titre.
- **JS** : uniquement pour le menu mobile, les filtres agenda et les formulaires. `defer` systématique.
- **Images** : WebP/AVIF, `srcset`, `width`/`height`, `loading="lazy"` sous la ligne de flottaison, `fetchpriority="high"` sur le hero.
- **Hero** : image ≤ 200 Ko, dimensions adaptées, pas de vidéo en autoplay.
- **Iframes** : façade clic-pour-charger (YouTube, cartes).
- **PDF** : allégés, jamais indispensables à la compréhension.
- **Cache** : pages HTML en cache, purge sélective à la publication, `Cache-Control: public, max-age=...` sur les assets versionnés.
- **Base de données** : nettoyage des révisions et des transients (tâche mensuelle).

---

## 7. Sécurité

### Hébergement & infrastructure

- [ ] WAF actif (Cloudflare + hébergeur).
- [ ] TLS 1.3, HSTS (`max-age=31536000; includeSubDomains; preload`).
- [ ] HTTP/3.
- [ ] Sauvegardes quotidiennes chiffrées, hors site, 30 jours.
- [ ] Test de restauration **trimestriel** documenté.
- [ ] Staging isolé (mot de passe, `noindex`).

### WordPress

- [ ] Dernière version, mises à jour mineures automatiques.
- [ ] Uniquement le thème `aikido30` et les extensions listées.
- [ ] `DISALLOW_FILE_EDIT` et `DISALLOW_FILE_MODS` en production.
- [ ] XML-RPC désactivé.
- [ ] Énumération des utilisateurs bloquée (`/wp-json/wp/v2/users`, `?author=`).
- [ ] API REST restreinte aux besoins réels.
- [ ] `WP_DEBUG` à `false` en production.
- [ ] Selts de sécurité régénérés à la mise en prod.
- [ ] Permissions fichiers 644 / dossiers 755, `wp-config.php` 600.
- [ ] Exécution PHP interdite dans `uploads/`.
- [ ] Listing de répertoires désactivé.
- [ ] En-têtes : `X-Content-Type-Options`, `X-Frame-Options`/`frame-ancestors`, `Referrer-Policy`, `Permissions-Policy`, `Content-Security-Policy` (d'abord en `Report-Only`).
- [ ] Page de connexion protégée (2FA, limitation de tentatives).
- [ ] Mot de passe fort, gestionnaire de mots de passe.
- [ ] Rôles : **Administrateur** = agence ; **Éditeur** = client ; pas de compte administrateur partagé.
- [ ] Compte `admin` inexistant.
- [ ] Journal d'activité activé.
- [ ] Surveillance uptime + alertes.

### Process

- Mises à jour **mensuelles** : staging → tests → production, avec sauvegarde avant.
- Correctifs de sécurité critiques appliqués sous 48 h.
- Revue trimestrielle des comptes et des extensions.
- Procédure d'incident : sauvegarde, restauration, analyse, rapport.

---

## 8. SEO technique

- Rank Math configuré : titles, descriptions, OG par défaut, sitemap, breadcrumbs, redirections.
- **Sitemap** : `/sitemap_index.xml`, soumis à Google Search Console et Bing Webmaster.
- `robots.txt` propre, pas de blocage accidentel.
- Canonical sur toutes les pages.
- `noindex` : recherche interne, archives d'auteur, tags, pièces jointes, pages techniques.
- Schema : `Organization` / `SportsClub`, `Event`, `BreadcrumbList`, `WebSite`.
- 404 surveillées (Rank Math Redirections + Search Console).
- Un seul H1 par page, hiérarchie valide.
- Maillage interne : chaque page club ↔ disciplines ↔ inscription.
- Redirections 301/410 : voir fichier 05.

---

## 9. Mesure d'audience

- **Matomo auto-hébergé** (ou Plausible) configuré **sans cookie** et anonymisation IP.
- Événements suivis :
  - clic sur `tel:`
  - clic sur `mailto:`
  - envoi du formulaire de contact
  - début / étape / fin du formulaire d'inscription
  - clic « payer »
  - téléchargement PDF
- Tableau de bord mensuel : visites, sources, pages clubs, conversions.
- Aucun pixel publicitaire, aucun Google Analytics par défaut.

---

## 10. Accessibilité

Cible : **RGAA 4.1 niveau AA** (équivalent WCAG 2.2 AA).

- HTML sémantique : `header`, `nav`, `main`, `section`, `footer`, un seul `h1`.
- Lien d'évitement, landmarks, fil d'Ariane.
- Contraste ≥ 4,5:1 (texte normal) et ≥ 3:1 (grand texte, composants).
- Focus visible sur tous les éléments interactifs.
- Navigation clavier complète, pas de piège au clavier.
- Formulaires : labels explicites, erreurs décrites, `aria-describedby`, pas de placeholder comme label.
- Images : `alt` pertinent, `alt=""` pour le décoratif.
- Vidéos : sous-titres, pas d'autoplay.
- PDF : balisés, ou équivalent HTML.
- `prefers-reduced-motion` respecté.
- Cibles tactiles ≥ 44×44 px.
- Test avec NVDA + navigation clavier + zoom 200 %.

---

## 11. Emails & formulaires

- Formulaire de contact : anti-spam (honeypot + Cloudflare Turnstile), notification à l'équipe, accusé de réception.
- Formulaire d'inscription : voir fichier 04.
- Aucune donnée de santé collectée en ligne.

---

## 12. Environnements & déploiement

| Environnement | Usage | Accès |
|---|---|---|
| Local | Développement | Développeur |
| Staging | Recette client, tests | Client + agence, protégé |
| Production | Public | Tout public |

- Versionnement **Git** du thème et des mu-plugins.
- Déploiement par Git ou WP-CLI, **jamais par FTP**.
- Base de données : export/import contrôlé, recherche-remplacement des URLs à la migration.
- Médias : synchronisation, vérification des liens.
- `wp-config.php` et secrets hors dépôt.

---

## 13. Maintenance

| Fréquence | Action |
|---|---|
| Quotidien | Sauvegarde automatique, surveillance uptime |
| Hebdomadaire | Vérification formulaires, logs, sauvegardes |
| Mensuel | Mises à jour staging → prod, rapport analytics, nettoyage DB, revue sécurité |
| Trimestriel | Test de restauration, revue des comptes, audit perf/accessibilité |
| Annuel | Revue des contenus, renouvellement TLS, mise à jour du plan |

