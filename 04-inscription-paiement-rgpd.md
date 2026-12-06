# 04 — Inscription, paiement & RGPD

---

## 1. Objectif

Permettre à un parent ou à un adulte de **s'inscrire en moins de 3 minutes**, depuis un mobile, sans imprimer de PDF, et de **payer en ligne** — tout en laissant les solutions hors ligne (chèques, espèces, Pass'Sport, ANCV) à ceux qui les préfèrent.

Aujourd'hui : 0 formulaire, un PDF de 1,75 Mo, un numéro de téléphone. C'est le principal point de fuite du site.

---

## 2. Parcours cible

```
Accueil / Club / Discipline
        │
        ▼
   /inscription/
        │
        ├── 1. Choisir son club
        ├── 2. Choisir son cours (selon l'âge)
        ├── 3. Voir le tarif
        ├── 4. Renseigner le pratiquant
        ├── 5. Consentements (RGPD, droit à l'image)
        ├── 6. Paiement (en ligne ou hors ligne)
        └── 7. Confirmation + email
```

Depuis une fiche club, le formulaire s'ouvre **pré-rempli** avec le club (paramètre `?club=poulx`).

---

## 3. Structure de la page `/inscription/`

| Section | Contenu |
|---|---|
| Hero | H1 « Inscription 2026-2027 », 3 étapes illustrées, CTA « Commencer » |
| Tarifs | Tableau par club et par cours, facilités de paiement |
| Documents | Certificat médical ou QS-SPORT, attestation, photo si besoin |
| Formulaire | Multi-étapes (voir §4) |
| Paiement | En ligne (HelloAsso/Stripe) ou hors ligne |
| FAQ | 6 questions : âge, tenue, certificat, remboursement, Pass'Sport, essai |
| Contact | Téléphone + email + lien contact |

---

## 4. Formulaire

**Outil :** module natif **aikido30 Inscription** (mu-plugin), formulaire en 3 étapes, validation serveur, anti-spam (honeypot + délai). Fluent Forms reste utilisé pour le contact et la newsletter.

### Étape 1 — Le cours

| Champ | Type | Règles |
|---|---|---|
| Club | liste | obligatoire, 2 valeurs |
| Cours | liste conditionnelle | dépend du club |
| Public | calculé | Jeunes / Ados / Adultes |
| Saison | caché | `2026-2027` |
| Tarif | calculé | affiché, non modifiable |

### Étape 2 — Le pratiquant

| Champ | Type | Règles |
|---|---|---|
| Prénom | texte | obligatoire |
| Nom | texte | obligatoire |
| Date de naissance | date | obligatoire, âge calculé |
| Adresse | texte | obligatoire |
| Code postal | texte | 5 chiffres |
| Ville | texte | obligatoire |
| Email | email | obligatoire, validé |
| Téléphone | tel | obligatoire, format FR |
| Contact d'urgence (nom + téléphone) | texte | obligatoire pour les mineurs |
| Responsable légal (nom, email, téléphone) | groupe | si mineur |
| Comment avez-vous connu le club ? | liste | facultatif |
| Informations complémentaires | textarea | facultatif, 500 caractères |

### Étape 3 — Consentements

| Case | Obligatoire |
|---|---|
| J'ai lu la politique de confidentialité et j'accepte le traitement de mes données pour l'inscription | ✅ |
| Je fournirai un certificat médical ou un QS-SPORT au premier cours | ✅ |
| J'autorise la prise de photos/vidéos et leur diffusion sur le site et les réseaux | ❌ (opt-in séparé) |
| Je souhaite recevoir la newsletter | ❌ (opt-in séparé, double opt-in) |

> **Aucun document de santé n'est téléversé.** Le certificat est présenté au club. On évite ainsi de stocker des données sensibles au sens de l'article 9 du RGPD.

### Étape 4 — Paiement

| Option | Traitement |
|---|---|
| Carte bancaire en ligne | Redirection HelloAsso ou Stripe Checkout |
| 3 chèques | Enregistré « paiement hors ligne », instructions par email |
| Espèces | Enregistré « paiement hors ligne », à régler au club |
| Pass'Sport | Code saisi, validation manuelle par le club, reste à payer en ligne ou sur place |
| Chèques ANCV | Enregistré « hors ligne » |

### Récapitulatif avant validation

Club · cours · pratiquant · tarif · mode de paiement · consentements. Bouton « Confirmer et payer ».

---

## 5. Tarifs : modèle de données

Le tarif dépend du **club**, du **cours** et du **nombre de cours par semaine**.

```json
{
  "poulx": {
    "aikido-jeunes-1": { "label": "Aïkido jeunes — 1 cours/semaine", "prix": 115, "public": "6-13" },
    "aikido-jeunes-2": { "label": "Aïkido jeunes — 2-3 cours/semaine", "prix": 155, "public": "6-13" },
    "ados-adultes":    { "label": "Ados/adultes — 2 cours/semaine", "prix": 165, "public": "14+" }
  }
}
```

Ce fichier est la **source unique** utilisée par :
1. le tableau de la page Inscription,
2. le formulaire (prix calculé),
3. les fiches club.

Il est mis à jour chaque saison, dans un seul endroit.

---

## 6. Paiement en ligne : HelloAsso ou Stripe

| Critère | HelloAsso | Stripe |
|---|---|---|
| Statut | Plateforme des associations françaises | Prestataire de paiement international |
| Coût | **Gratuit pour l'association, aucune commission** (modèle financé par les pourboires des payeurs) | **1,5 % + 0,25 €** par carte EEE |
| Adhésions | Gestion des adhérents, reçus, relances | Non |
| Reçus fiscaux | Oui | Non |
| Intégration | Redirection / lien de paiement | Checkout intégré, webhooks |
| Comptabilité | Export dédié association | Export Stripe |
| Expérience | Très connue des familles françaises | Standard e-commerce |
| Mise en place | Rapide si compte existant | Rapide, compte pro |

### Recommandation

**HelloAsso** si l'association gère déjà ses adhésions et veut des reçus — c'est le choix le plus cohérent pour un club. Le formulaire du site collecte les informations, puis redirige vers le checkout HelloAsso avec le bon montant.

> **Décision : HelloAsso Checkout est retenu.** L'intégration utilise l'API Checkout : OAuth client credentials, création d'une intention de paiement, redirection vers HelloAsso, vérification du paiement au retour et webhook. Les liens de paiement par cours restent un secours ; Stripe reste une alternative technique non retenue.

**Stripe** si le client veut une expérience 100 % intégrée et un rapprochement simple dans le back-office.

> Dans les deux cas : **aucune donnée de carte ne transite ni n'est stockée sur le site**. Le site ne fait que rediriger vers un checkout hébergé.

---

## 7. Emails automatiques

| Destinataire | Déclencheur | Contenu |
|---|---|---|
| Pratiquant / responsable | Inscription validée | Récapitulatif, montant, statut, adresse du dojo, quoi apporter, contact |
| Pratiquant / responsable | Paiement échoué | Lien de reprise, alternative hors ligne |
| Club | Nouvelle inscription | Toutes les infos + statut de paiement |
| Admin aikido30 | Nouvelle inscription | Copie + lien back-office |
| Newsletter | Opt-in | Email de confirmation Brevo (double opt-in) |
| Pratiquant | J-7 avant la reprise | Rappel certificat + horaires (option) |

Délivrabilité : SPF, DKIM, DMARC, SMTP Brevo.

---

## 8. Back-office & exploitation

- Liste des inscriptions dans **Inscriptions** (CPT dédié) : colonnes club, cours, montant, statut ; export CSV.
- Export CSV pour la comptabilité et les listes de présence.
- Statuts : `en attente`, `payé`, `hors ligne`, `remboursé`, `annulé`.
- Rapprochement mensuel : export formulaire ↔ export HelloAsso/Stripe.
- Aucun accès administrateur pour le client : rôle **Éditeur** + accès aux formulaires.
- Les données sont supprimées ou anonymisées selon la durée de conservation (voir §9).

---

## 9. RGPD

### Responsable de traitement

L'association aikido30 (dénomination, siège, contact à faire figurer dans les mentions légales).

### Données collectées

| Catégorie | Exemples | Base légale | Durée |
|---|---|---|---|
| Identification | nom, prénom, date de naissance | Contrat | 3 ans après la dernière saison |
| Contact | email, téléphone, adresse | Contrat | 3 ans |
| Inscription | club, cours, tarif, statut de paiement | Contrat | 3 ans |
| Comptabilité | montant, date, mode | Obligation légale | 10 ans |
| Urgence | nom + téléphone du contact | Intérêt vital | 1 saison |
| Newsletter | email | Consentement | Jusqu'au retrait |
| Image | photos/vidéos | Consentement | Jusqu'au retrait |
| Formulaire non abouti | données saisies | Intérêt légitime | 12 mois maximum |

**Aucune donnée de santé** n'est collectée ni stockée. Le certificat médical est remis en main propre au club et conservé par lui selon ses propres obligations.

### Sous-traitants

| Sous-traitant | Rôle | Localisation |
|---|---|---|
| Hébergeur | Hébergement | UE |
| Cloudflare | CDN / WAF | UE / États-Unis (SCC) |
| Brevo | Emails, newsletter | France / UE |
| HelloAsso ou Stripe | Paiement | France / UE |
| Matomo (auto-hébergé) | Mesure d'audience | UE |

Un **registre des traitements** est tenu et mis à jour.

### Droits des personnes

- Information claire sur la page `/inscription/` et `/confidentialite/`.
- Consentements **non pré-cochés**, séparés (données / image / newsletter).
- Droit d'accès, de rectification, d'effacement, de limitation, d'opposition et de portabilité.
- Contact : `aikido30@aikido30.fr`.
- Réponse sous 1 mois.
- Réclamation possible auprès de la CNIL.

### Mineurs

- Formulaire rempli par le responsable légal.
- Consentement parental explicite pour les données et pour l'image.
- Aucune communication marketing directe à un mineur.

### Cookies

- Analytics **sans cookie** (Matomo configuré en mode exempté) → **pas de bandeau cookie**.
- Si un outil tiers dépose des cookies (Brevo, Stripe), il est chargé uniquement sur l'action concernée et mentionné dans la politique.
- Aucun pixel publicitaire, aucun traceur social.

### Sécurité des données

- HTTPS partout, HSTS.
- Accès back-office par mot de passe fort + 2FA.
- Comptes nominatifs, moindre privilège.
- Sauvegardes chiffrées, accès restreint.
- Journalisation des accès administrateurs.
- Procédure de violation de données : qualification, notification CNIL sous 72 h si nécessaire, information des personnes.

---

## 10. Critères d'acceptation

- [ ] Parcours complet réalisable sur mobile en moins de 3 minutes.
- [ ] Prix correct calculé pour les 2 clubs et tous les cours.
- [ ] Formulaire pré-rempli depuis une fiche club.
- [ ] Validation en ligne des champs, messages d'erreur explicites.
- [ ] Consentements séparés, aucun pré-coché.
- [ ] Paiement HelloAsso testé sur staging HTTPS (carte de test), statut **Payé**, email de confirmation, webhook reçu.
- [ ] Email de confirmation reçu en moins d'une minute.
- [ ] Export CSV exploitable.
- [ ] Aucune donnée de carte sur le site.
- [ ] Aucune donnée de santé collectée.
- [ ] Page confidentialité publiée avant mise en ligne.
- [ ] Test d'accessibilité clavier + lecteur d'écran.
- [ ] Test de charge : 50 inscriptions simultanées sans erreur.
