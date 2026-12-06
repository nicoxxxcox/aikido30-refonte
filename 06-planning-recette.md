# 06 — Planning, recette & exploitation

---

## 1. Phasage

| Phase | Contenu | Charge | Durée |
|---|---|---|---|
| 0 — Cadrage | Validation du dossier, décisions, accès | 3 j | 1 sem. |
| 1 — UX & contenus | Arborescence, parcours, inventaire, textes, collecte photos | 8 j | 2 sem. |
| 2 — Design | Logo, design system, maquettes desktop/mobile | 10 j | 2–3 sem. |
| 3 — Développement | Thème FSE, templates, patterns, CPT, formulaires, paiement | 23 j | 4–5 sem. |
| 4 — Migration | Contenus, médias, événements, redirections | 8 j | 2 sem. (parallèle) |
| 5 — Recette | Fonctionnel, perf, a11y, sécurité, SEO, RGPD | 5 j | 1 sem. |
| 6 — Lancement | Mise en prod, DNS, formation, support | 5 j | 1 sem. |

**Total : ~62 jours-homme · 10 à 12 semaines calendaires.**

> La charge de contenu (rédaction, photos, tarifs) est portée par le client ou fait l'objet d'un forfait séparé.

---

## 2. Jalons

| Jalon | Date cible | Validation |
|---|---|---|
| J1 — Dossier de cadrage validé | S1 | Client |
| J2 — Arborescence + contenus collectés | S3 | Client |
| J3 — Maquettes validées | S5 | Client |
| J4 — Site de recette complet | S9 | Client + agence |
| J5 — Recette finale | S10 | Client |
| J6 — Mise en ligne | S11 | Client + agence |
| J7 — Fin de support | S15 | Client |

---

## 3. RACI simplifié

| Tâche | Client | Agence |
|---|---|---|
| Décisions de contenu | **A** | C |
| Textes et photos | **R** | C |
| Tarifs et horaires | **R** | C |
| Design | C | **R** |
| Développement | I | **R** |
| Migration | C | **R** |
| Recette | **A** | **R** |
| Mise en production | I | **R** |
| Formation | C | **R** |
| Maintenance | **A** | **R** |

---

## 4. Recette fonctionnelle

### Navigation & liens
- [ ] Les 6 entrées du header + CTA fonctionnent.
- [ ] Les 2 pages clubs sont accessibles en 2 clics depuis l'accueil.
- [ ] Aucun lien interne en 404 (crawl complet).
- [ ] Aucun lien en `http://`.
- [ ] Fil d'Ariane correct sur toutes les pages.
- [ ] Menu mobile : ouverture, fermeture, focus, scroll bloqué.
- [ ] Lien d'évitement fonctionne.

### Formulaires
- [ ] Contact : envoi, accusé de réception, notification admin.
- [ ] Inscription : 2 clubs × tous les cours, prix correct.
- [ ] Pré-remplissage depuis une fiche club.
- [ ] Champs obligatoires, messages d'erreur, validation email/téléphone.
- [ ] Consentements séparés, non pré-cochés.
- [ ] Anti-spam (Turnstile + honeypot).
- [ ] Export CSV.
- [ ] Aucune donnée de santé.

### Paiement
- [ ] Paiement test réussi (carte de test).
- [ ] Paiement refusé géré (message + reprise).
- [ ] Webhook reçu, statut mis à jour.
- [ ] Email de confirmation.
- [ ] Remboursement testé.
- [ ] Mode hors ligne (3 chèques, espèces, Pass'Sport, ANCV).

### Agenda
- [ ] Les 13 événements migrés sont présents avec les bonnes dates.
- [ ] Tri chronologique.
- [ ] Filtres type/public/club.
- [ ] Fiche événement : plan, tarif, inscription, `.ics`.
- [ ] Bascule automatique des événements passés.

### Contenus
- [ ] Toutes les pages sont rédigées, sans placeholder.
- [ ] Fautes corrigées (Mohirei, Faciltés, etc.).
- [ ] Saison 2026-2027 à jour.
- [ ] PDF allégés et accessibles.
- [ ] `alt` sur toutes les images informatives.
- [ ] Aucune mention JAPANDO.

### Technique
- [ ] 301/410 conformes au fichier 05.
- [ ] Sitemap valide.
- [ ] `robots.txt` correct.
- [ ] 404 personnalisée.
- [ ] Recherche interne fonctionne.
- [ ] Flux RSS valide.

---

## 5. Recette performance

| Test | Seuil | Outil |
|---|---|---|
| Lighthouse mobile (accueil, club, inscription) | ≥ 90 partout | PSI |
| LCP mobile | < 2,0 s | PSI / CrUX |
| CLS | < 0,05 | PSI |
| INP | < 200 ms | PSI |
| TTFB | < 400 ms | WebPageTest |
| Poids accueil | < 600 Ko | DevTools |
| Requêtes | < 30 | DevTools |
| CSS + JS | < 200 Ko | DevTools |
| Images | WebP/AVIF, dimensions, lazy | DevTools |
| Test 3G lente | utilisable | DevTools throttling |

---

## 6. Recette accessibilité

- [ ] Navigation clavier complète (header, menu, formulaires, agenda).
- [ ] Focus visible partout.
- [ ] Contraste ≥ 4,5:1 (textes) et ≥ 3:1 (composants).
- [ ] Un H1 par page, hiérarchie valide.
- [ ] `alt` pertinents, décoratifs vides.
- [ ] Formulaires : labels, erreurs, aides.
- [ ] Zoom 200 % sans perte.
- [ ] Lecteur d'écran (NVDA) : parcours accueil + inscription.
- [ ] `prefers-reduced-motion` respecté.
- [ ] Cibles tactiles ≥ 44 px.
- [ ] Aucun contenu clignotant, aucun autoplay.

---

## 7. Recette sécurité

- [ ] HTTPS, HSTS, redirections HTTP/www.
- [ ] En-têtes de sécurité présents.
- [ ] 2FA active sur les comptes admin.
- [ ] `/wp-json/wp/v2/users` bloqué.
- [ ] XML-RPC désactivé.
- [ ] Édition de fichiers désactivée.
- [ ] Aucun plugin/thème inactif.
- [ ] Sauvegarde testée et restaurée.
- [ ] Formulaire protégé (spam, injection, upload).
- [ ] Aucune donnée sensible en clair.
- [ ] Accès staging protégé.
- [ ] Journal d'activité actif.

---

## 8. Recette SEO

- [ ] Titles + meta descriptions uniques.
- [ ] Open Graph testé.
- [ ] Schema valide (Rich Results Test).
- [ ] Sitemap soumis.
- [ ] Redirections sans chaîne.
- [ ] Aucune page technique indexable.
- [ ] Aucun contenu dupliqué.
- [ ] Maillage interne cohérent.
- [ ] Search Console opérationnelle.
- [ ] Google Business Profile à jour.

---

## 9. Recette RGPD

- [ ] Politique de confidentialité publiée.
- [ ] Mentions légales publiées.
- [ ] Consentements documentés.
- [ ] Registre des traitements à jour.
- [ ] Contrats de sous-traitance (hébergeur, Brevo, paiement).
- [ ] Durées de conservation configurées.
- [ ] Procédure de suppression des données.
- [ ] Aucun cookie non nécessaire.
- [ ] Droit à l'image documenté.

---

## 10. Compatibilité

| Navigateur | Versions |
|---|---|
| Chrome | 2 dernières |
| Firefox | 2 dernières |
| Safari | 2 dernières |
| Edge | 2 dernières |
| iOS Safari | 16+ |
| Android Chrome | 2 dernières |

Résolutions testées : 360, 390, 768, 1024, 1280, 1440, 1920.

---

## 11. Formation du client

**Session de 2 h** (visio ou sur place) + guide PDF de 12 pages.

### Programme

1. Se connecter, comprendre les rôles.
2. Créer un article (titre, image, catégorie, publication).
3. Créer un événement (dates, lieu, tarif, affiche).
4. Modifier une page club (horaires, tarifs, texte, photo).
5. Ajouter des photos à la galerie.
6. Gérer le menu et les liens.
7. Consulter les inscriptions et exporter un CSV.
8. Mettre à jour la page Inscription (tarifs de la saison).
9. Comprendre les sauvegardes et les mises à jour.
10. Qui contacter en cas de problème.

### Livrables

- Guide illustré « Modifier aikido30.fr ».
- Vidéo de 10 min (option).
- Modèles de contenu (article, événement, page club).
- Charte éditoriale courte (ton, longueur, `alt`, CTA).

---

## 12. Maintenance

| Formule | Contenu |
|---|---|
| **Essentiel** | Mises à jour, sauvegardes, monitoring, sécurité, 1 h de contenu/mois |
| **Confort** | + 2 h de contenu/mois, rapport mensuel, support prioritaire |
| **Ponctuel** | Intervention à la demande |

### SLA proposé

| Incident | Prise en charge |
|---|---|
| Site down | 2 h ouvrées |
| Faille critique | 48 h |
| Bug bloquant | 2 jours ouvrés |
| Demande de contenu | 5 jours ouvrés |

---

## 13. Risques & parades

| Risque | Impact | Parade |
|---|---|---|
| Contenus non fournis à temps | Retard | Planning éditorial, relances, page « à compléter » |
| Photos non libres / droit à l'image | Juridique | Autorisations signées, banque d'images temporaire |
| Ouverture HelloAsso/Stripe longue (KYC) | Retard paiement | Lancer le dossier en phase 0, fallback hors ligne |
| Bascule DNS | Indisponibilité | TTL bas, test staging, rollback |
| Perte de trafic SEO | Baisse | Plan 301 testé, suivi 90 jours |
| Dérive de périmètre | Budget | Périmètre écrit, change requests |
| Conflit d'extensions | Bugs | Stack minimale, staging, tests |
| Client seul après livraison | Site dégradé | Formation, guide, contrat de maintenance |

---

## 14. Indicateurs de succès (6 mois)

| Indicateur | Cible |
|---|---|
| Inscriptions en ligne | ≥ 60 % des inscriptions de la saison |
| Formulaires de contact | ≥ 10 / mois |
| Clics sur le téléphone | mesurés et en hausse |
| Visites organiques | + 30 % |
| Pages clubs | top 5 des pages les plus vues |
| LCP mobile | < 2,0 s |
| Taux de 404 | < 1 % des sessions |
| Abonnés newsletter | ≥ 150 |

---

## 15. Prochaines étapes immédiates

1. **Valider ce dossier** (ou marquer les points à ajuster).
2. **Répondre aux 6 questions** du `README` (HelloAsso/Stripe, Aïkibaby, clubs retenus, tarifs, photos, archives).
3. **Ouvrir le dossier HelloAsso ou Stripe** dès maintenant (délai KYC).
4. **Collecter** : adresses GPS, horaires 2026-2027, tarifs, enseignants, photos, autorisations.
5. **Lancer la phase 1** : arborescence validée + maquettes.
6. **Planifier le kick-off** avec le client.
