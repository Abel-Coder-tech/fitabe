# FITAB — Proposition de mise à jour et d’extension de fitabe.com

**Réponse aux deux volets transmis par le Comité d’Organisation du FITAB le 14 décembre 2026**

| | |
|---|---|
| Émetteur | NOCTAM Communication |
| Destinataire | Comité d’Organisation du FITAB — M. SOBUR Babatundé EYISSE |
| Date | 15 décembre 2026 |
| Objet | Faisabilité, solution technique, délais, coût partenaire, hébergement, formation |

---

## 1. Lecture croisée des deux volets

Les deux documents poursuivent le même objectif, avec deux horizons différents.

| Volet | Portée | Échéance | Exigence dominante |
|---|---|---|---|
| **Volet 1** | Corriger le site existant (accueil, menu, médiathèque, ovation, contact, pages légales) | Avant le **11 janvier 2027** | Le site doit dire **exactement la même chose** que les rapports officiels : chiffres de bilan, pas chiffres d’annonce. |
| **Volet 2** | Créer les nouveaux modules (éditions, talents, médiathèque classée, actualités, candidatures, etc.) | M9 le **11 janvier 2027**, reste Phase 1 avant le 31 janvier, Phase 2 au 31 mars, Phase 3 avant juillet 2027 | Faire de fitabe.com la **mémoire officielle et traçable** du FITAB : rien ne se supprime, adresse fixe par contenu, saisie simple par le Comité. |

### L’idée directrice proposée

**Une seule source de vérité.** Les chiffres du bilan, les dates d’ouverture des candidatures, les textes de l’accueil et les statuts des éditions ne seront plus écrits « en dur » dans les pages : ils seront saisis une seule fois dans l’administration, puis réutilisés partout (accueil, dossiers d’édition, rapports, partage social). C’est la condition pour qu’un journaliste ou une institution compare le site aux rapports officiels sans trouver d’écart.

### Quatre arbitrages à valider avec le Comité

1. **A3 / A4 — boutons de l’accueil.** Le volet 1 demande simultanément de transformer « Découvrir le festival » en appel aux candidatures et de remplacer « Offrir une ovation » par « Revivre l’édition 2026 ». Proposition : **deux boutons distincts** — « Candidater » (libellé piloté par la date du 11 janvier) et « Revivre l’édition 2026 » ; l’accès à l’ovation reste disponible dans le menu et sur la page Ovation (conformément à O1).
2. **Chiffres.** Remplacer « 30 000 spectateurs visés » par « plus de 7 500 spectateurs en 2026 » est un changement de nature (annonce → bilan). Il faut que le Comité fournisse la **fiche de chiffres officielle** avec sa source, afin qu’aucune page, aucun partage social et aucun rapport ne garde l’ancien chiffre.
3. **Vidéos.** Le cahier des charges prévoit des vidéos par édition et par étape. Nous recommandons de **les héberger sur la chaîne YouTube officielle** et de les intégrer en lecture intégrée (embed), plutôt que de les stocker sur l’hébergement : c’est plus rapide sur mobile, cela évite de saturer le disque et cela garantit que le classement par édition reste le même sur le site et sur YouTube.
4. **Validation des contenus.** Le principe « rien ne se supprime » implique qu’une édition clôturée devient **en lecture seule**. Il faut donc désigner une personne du Comité habilitée à clôturer une édition et à valider les chiffres publiés.

---

## 2. Ce qui existe déjà et que nous réutiliserons

Le site n’est pas à reconstruire : il est construit sur **Laravel 12 / PHP 8.2 / MySQL**, avec une administration déjà sécurisée. La plupart des modules du volet 2 sont des **extensions** de ce qui est en place, pas des projets neufs.

| Existant | Réutilisation pour le volet 2 | Travail nécessaire |
|---|---|---|
| Table `parametres` (textes de l’accueil, dates de vote, libellés) | Source unique pour A1–A9, dates d’ouverture/fermeture, libellés des boutons, e-mail officiel | Ajouter les chiffres de bilan, les dates de candidature, les liens réseaux |
| Table `resultats` (déjà indexée par `annee_edition`, avec publication) | Base du **dossier permanent par édition** (M2) | Ajouter fiche d’identité, étapes, jurys, palmarès, rapports PDF, statut de clôture |
| Table `candidats` (photo, catégorie, notes de jury, places) | Base de la **base des talents** (M3) | Ajouter parcours par étape, statut, rang, prix, suivi 12 mois, slug permanent ; **arrêter la suppression des candidats entre les étapes** |
| Table `medias` (photos et vidéos) | Base de la médiathèque (M4 / MD1–MD4) | Ajouter `edition_id`, `etape`, `talent_id`, légende, date, crédit photo ; rattacher les médias existants aux périodes |
| `partenaires` et `soutiens` | Partenaires par édition (M8) | Ajouter `edition_id` et type (institutionnel, officiel, média) |
| Formulaire de contact public + table `contacts` | C6 est **déjà en place** | Changer l’adresse de destination en `fitabe26@gmail.com`, vérifier la boîte |
| `subscribers` + route `/newsletter` | M13 est **partiellement en place** | Ajouter le lien WhatsApp et une page d’inscription claire |
| Système de votes / ovations sécurisé (vérification FedaPay, confirmation atomique, audit quotidien) | Page Ovation (O1–O3) | Renommer le bouton, ajouter le texte explicatif, **ne pas modifier le mécanisme de paiement sans tests** |
| Administration avec rôles `super_admin` et `editor` | « Administrateur / rédacteur » demandés | Mapping des droits : rédacteur = saisie, administrateur = validation et clôture |
| Sitemap XML, métadonnées et données structurées, cache HTTP, compression, images WebP | T1, T2, T3 | Compléter les métadonnées par page, ajouter les nouvelles routes au sitemap, Search Console |

**C6 et T1 sont donc déjà traités pour l’essentiel** ; ils nécessitent une vérification et un réglage, pas un développement.

---

## 3. Architecture proposée

### Principes

- **Rien ne se supprime** : un contenu change de `statut` (`en_cours`, `close`, `archivee`). Une édition close passe en lecture seule.
- **Adresse fixe** : slug stable par contenu — `/editions/2026`, `/editions/origines-2023-2025`, `/talents/covi-armanda`, `/actualites/{slug}`.
- **Mobile d’abord** : images WebP redimensionnées, chargement différé, vidéos en embed, aucune page lourde au premier affichage.
- **Bilingue** : dossiers `lang/fr` et `lang/en`, sélecteur FR/EN mémorisé, repli sur le français pour les contenus non traduits.
- **Charte conservée** : braise, bronze, crème — aucun changement d’identité visuelle.
- **Saisie simple** : formulaires d’administration avec champs datés, listes déroulantes et bibliothèque d’images ; pas de code à écrire pour le Comité.

### Évolutions du modèle de données (toutes additives, aucune migration destructive)

| Table / champ | Finalité | Modules |
|---|---|---|
| `editions` : `annee`, `slug`, `statut`, dates, lieux, thème, chiffres clés, `rapport_pdf` | Dossier permanent par édition + espace des origines | M2 |
| `talents` + `talent_editions` : `etape`, `statut`, `rang`, `note`, `prix`, `accompagnement_12_mois` | Parcours complet, sans suppression | M3 |
| `medias` : `edition_id`, `etape`, `talent_id`, `legende`, `date`, `credit`, `type` | Classement par édition et étape | M4, MD1–MD4 |
| `articles` : `titre`, `slug`, `categorie`, `contenu`, `date_publication`, `statut` | Actualités et archives | M5 |
| `candidatures` : catégorie, commune, contacts, pièces, consentements, `statut` | Formulaire 2027, dates d’ouverture/fermeture | M9 |
| `jurys`, `palmares`, `presse`, `documents` | Contenus d’édition vérifiables | M2, M10, M11 |
| `edition_partenaires` (pivot) | Partenaires rattachés à leur édition | M8 |
| `parametres` : chiffres de bilan, dates, e-mail officiel, liens réseaux | Source unique des textes et chiffres | Volet 1 entier |

Les données existantes sont **rattachées**, jamais réécrites ni effacées. Les anciennes valeurs d’annonce sont archivées dans un champ séparé si le Comité souhaite en conserver la trace.

---

## 4. Réponse au volet 1 — point par point

| N° | Demande | Réponse proposée | Délai |
|---|---|---|---|
| **A1** | Badge « FITAB 2027 · 5e édition » | Possible. Libellé piloté depuis `parametres`. | Phase 1a |
| **A2** | Titre conservé, sous-titre inchangé | Possible. Aucune modification. | — |
| **A3** | « Candidatures dès le 11 janvier » puis « Candidater à la 5e édition » | Possible. Bascule automatique à la date définie dans l’administration ; lien vers M9. | Phase 1a |
| **A4** | « Revivre l’édition 2026 » | Possible. Nouveau lien vers `/editions/2026`. Voir arbitrage 1 pour l’ovation. | Phase 1a |
| **A5** | « 115 candidats en 2026 » | Possible. Chiffre saisi dans `parametres`, avec source. | Phase 1a |
| **A6** | « + de 7 500 spectateurs en 2026 » | Possible. Remplacement du chiffre d’annonce. | Phase 1a |
| **A7** | 6 catégories conservées | Possible. | — |
| **A8** | « 3 300 000 FCFA de prix remis en 2026 » | Possible. Chiffre saisi dans `parametres`. | Phase 1a |
| **A9** | Ajouter « 11 lauréats » et « 17 talents accompagnés 12 mois » | Possible. Bloc de chiffres étendu à 6 valeurs, piloté depuis l’administration. | Phase 1a |
| **A10** | Photo ou courte vidéo muette en boucle de la Grande Finale | **Possible avec adaptation.** Photo WebP légère recommandée ; si vidéo : fichier compressé, `muted`, `loop`, `poster`, désactivé sur réseau faible et `prefers-reduced-motion`. Fichier fourni par le Comité. | Phase 1a / 1b |
| **A11** | Texte de présentation mis à jour (4 éditions, bilan 2026, extension 2027 aux 14 communes) | Possible. Texte fourni par le Comité, saisi dans `parametres`. | Phase 1a |
| **M1** | Entrée « Candidater » immédiate, page d’attente puis formulaire | Possible. Page d’attente avec compte à rebours jusqu’au 11 janvier, puis redirection vers M9. | Phase 1a |
| **M2** | Menu complet réorganisé selon l’arborescence du volet 2 | Possible. Nouveau menu en 9 entrées ; activé quand les rubriques correspondantes sont prêtes. | Phase 1b → 2 |
| **MD1** | Éditions 1–3 (2023-2025, STAPB) dans un espace unique, puis une par édition | Possible. Nouveaux champs sur `medias` + page « Les origines ». Classement fourni par le Comité. | Phase 1b |
| **MD2** | Classement par étape à partir de 2026 | Possible. Champ `etape` avec filtres : présélections, tournée et formation, demi-finales, Grande Finale, cérémonies. | Phase 1b |
| **MD3** | Playlists YouTube par période / édition | Possible. Intégration d’IDs de playlists fournis par le Comité, dans la bonne édition. | Phase 1b |
| **MD4** | Légende, date, crédit photo | Possible. Champs ajoutés au formulaire d’administration et affichés sous chaque image. | Phase 1b |
| **O1** | Conserver la page Ovation, renommer le bouton, retirer celui de l’accueil | Possible. Accès déplacé dans le menu et le pied de page. | Phase 1a |
| **O2** | Texte explicatif en haut de la page Ovation | Possible. Texte fourni par le Comité, saisi dans `parametres`. | Phase 1a |
| **O3** | Lier Ovation aux fiches talents | Possible avec adaptation. Nécessite M3 ; réalisé après la Phase 1b. | Phase 2 |
| **C1** | Afficher `fitabe26@gmail.com` | Possible. Adresse à configurer aussi comme destinataire du formulaire. | Phase 1a |
| **C2** | « Siège : Agbokou, Maison Okéké, Porto-Novo, Bénin » | Possible. | Phase 1a |
| **C3** | Orthographe officielle des catégories | Possible. « Théâtre, Danse, Musique, Percussions, Arts visuels, Stylisme-Modélisme ». | Phase 1a |
| **C4** | Année automatique dans le copyright | **Déjà fait.** `{{ date('Y') }}`. Vérification incluse. | — |
| **C5** | Vérifier les liens des réseaux sociaux | Possible. Liens exacts à fournir par le Comité ; contrôle un par un. | Phase 1a |
| **C6** | Formulaire de contact vers `fitabe26@gmail.com` | **Déjà en place.** Reconfiguration du destinataire + test d’envoi. | Phase 1a |
| **L1** | Règlement 2027 + règlement 2026 archivé téléchargeable | Possible. Deux PDF fournis par le Comité. | Phase 1a |
| **L2** | Mentions légales (éditeur, RCCM, IFU, directeur, hébergeur, crédits photo) | Possible. Données à fournir. | Phase 1a |
| **L3** | Confidentialité : données candidats, droit à l’image, mineurs | Possible. Rédaction à partir des éléments fournis ; validation juridique recommandée. | Phase 1a |
| **L4** | CGU adaptées candidatures et ovations | Possible. Relecture et mise à jour. | Phase 1a |
| **T1** | Vitesse mobile, images compressées, chargement progressif | **En cours de déploiement.** Variantes WebP, chargement différé, budget de génération par requête, cache des paramètres. À valider en production après accès au serveur. | Phase 1a |
| **T2** | Aperçu et description propres pour chaque page (WhatsApp / Facebook) | Possible. Balises Open Graph et Twitter par page, avec image par défaut ; à compléter pour les nouvelles rubriques. | Phase 1b |
| **T3** | Titre/description par page, Google Search Console | Possible. Métadonnées gérées dans l’admin ; fichier de vérification à déposer. Accès Google à fournir par le Comité. | Phase 1b |
| **T4** | Statistiques de visite accessibles au Comité | Possible avec adaptation. Tableau de bord de statistiques respectant la vie privée ; accès en lecture seule pour le Comité. | Phase 2 |

---

## 5. Réponse au volet 2 — modules M1 à M13

Les efforts indiqués sont des **ordres de grandeur à valider** après la séance de cadrage et réception des contenus. Le coût partenaire est présenté en §8.

| Module | Faisabilité | Intégration technique | Phase / échéance | Effort indicatif |
|---|---|---|---|---|
| **M1 — Le FITAB** | Possible | Page unique avec frise (Liens vers `/editions/...`), vision, copromoteurs, comité. Réutilise `parametres` et les contenus existants sur les promoteurs. | Phase 2 — 31 mars | 2 j |
| **M2 — Éditions** | Possible | Nouvelle table `editions` + modèle de page unique. Extension de `resultats` (déjà par année). Statut `close` = lecture seule. Page d’accueil avec carte « Les origines » puis cartes 2026, 2027… | **Phase 1 — 31 janvier** | 6 j |
| **M3 — Talents** | Possible avec adaptation | Extension de `candidats`. Table de parcours par édition/étape, statuts, rangs, notes, prix, suivi 12 mois. Listes générées automatiquement (« Lauréats 2026 »…). **Arrêt de la suppression des photos entre étapes.** | **Phase 1 — 31 janvier** | 5 j |
| **M4 — Médiathèque** | Possible | Champs `edition_id`, `etape`, `talent_id`, `legende`, `date`, `credit` sur `medias`. Filtres et playlists YouTube intégrées à la bonne édition. | **Phase 1 — 31 janvier** | 3 j |
| **M5 — Actualités** | Possible | Table `articles`, catégories, archives mois/année, partage WhatsApp/Facebook, aucun article supprimé (statut `archive`). | **Phase 1 — 31 janvier** | 3 j |
| **M6 — Héritage TOWAKONOU / MISTER OKÉKÉ** | Possible avec adaptation | Galerie par décennie et documents numérisés. La qualité dépend des archives fournies ; prévoir numérisation des documents physiques. | Phase 3 — avant juillet 2027 | 3 j (+ numérisation) |
| **M7 — Porto-Novo capitale culturelle** | Possible avec adaptation | Fiches lieux (photo, texte, adresse) + carte interactive. Contenus vérifiés avec sources ; dépendance forte aux données historiques fournies. | Phase 3 — avant juillet 2027 | 4 j |
| **M8 — Partenaires** | Possible | Table pivot `edition_partenaires` (institutionnels, officiels, médias) + page « Devenir partenaire » avec dossier téléchargeable et formulaire. | Phase 2 — 31 mars | 2 j |
| **M9 — Candidatures en ligne** | Possible | Formulaire par catégorie, uploads, consentements (règlement, droit à l’image, autorisation parentale), accusé de réception e-mail, tableau de suivi et export Excel, ouverture/fermeture automatiques aux dates. Sécurité : validation serveur, limitation du nombre d’envois, journalisation. | **Phase 1 — en ligne le 11 janvier** | 8 j |
| **M10 — Espace presse** | Possible | Communiqués datés, dossier de presse, logos et photos HD, contact presse. Réutilise le module Actualités. | Phase 2 — 31 mars | 2 j |
| **M11 — Rapports et transparence** | Possible | PDF par édition + bilan chiffré, liés au dossier d’édition. | Phase 2 — 31 mars | 1,5 j |
| **M12 — Version anglaise** | Possible avec adaptation | Sélecteur FR/EN, dossiers `lang/fr` et `lang/en`. Minimum : Accueil, Le FITAB, Éditions, Partenaires, Contact. La traduction des contenus éditoriaux est à fournir par le Comité. | Phase 2 — 31 mars | 3 j (hors traduction) |
| **M13 — Inscription aux nouvelles** | Possible | Extension du module `subscribers` existant + lien WhatsApp officiel. | Phase 2 — 31 mars | 0,5 j |
| **Espace d’administration** | Possible | Comptes nominatifs, rôles `super_admin` / `editor`, formulaires simples pour édition, talent, média, article, partenaire, candidature. Sauvegardes automatiques. Manuel admin existant à compléter. | Transverse — Phase 1 | 3 j |

**Total indicatif Phase 1 : environ 25 jours-homme**, dont 8 pour M9. Ce chiffre suppose que les contenus du Comité arrivent avant le 22 décembre pour la phase 1a et avant le 5 janvier pour le reste.

---

## 6. Calendrier proposé

| Phase | Période | Livrables | Condition de réussite |
|---|---|---|---|
| **0 — Cadrage** | 15 → 22 décembre 2026 | Réunion de cadrage, validation des arbitrages, grille de saisie des chiffres et des médias, maquettes courtes | Réception du pack de données du Comité |
| **1a — Urgent** | 22 décembre → 10 janvier 2027 | M9 en ligne, accueil corrigé (A1–A9, A11), menu « Candidater », pages légales 2027, e-mail et réseaux corrigés (C1–C5), O1–O2, T1 validé en production | Règlement 2027, textes, chiffres officiels et liens réseaux reçus avant le 22 décembre |
| **1b — Mémoire** | 11 → 31 janvier 2027 | M2, M3, M4, M5, T2, T3 — origines 2023-2025 et dossier 2026 remplis | Dossier 2026 complet, listes de talents, médias classés reçus avant le 5 janvier |
| **2 — Ouverture** | 1er février → 31 mars 2027 | M1, M8, M10, M11, M12, M13 | Textes, traduction anglaise, dossier de presse, rapports PDF |
| **3 — Héritage** | Avant les présélections de juillet 2027 | M6 et M7 | Archives et sources historiques fournies |

Le calendrier est **compatible avec les échéances demandées**, à une condition : les contenus du Comité doivent arriver aux dates indiquées. Sans contenu, la structure technique peut être prête mais les pages resteront vides.

---

## 7. Hébergement, sauvegardes, maintenance, formation

### Hébergement

- L’hébergement actuel (**o2switch**, mutualisé, disque NVMe, PHP 8.2, MySQL) est **suffisant** pour les images optimisées, la base de données et les PDF.
- Les **vidéos ne sont pas stockées sur l’hébergement** : elles restent sur YouTube et sont intégrées en lecture intégrée. Cela évite la saturation du disque et améliore nettement le chargement sur mobile.
- Les images sont servies en **WebP redimensionné** avec conservation des originaux, génération à la volée limitée et commande de pré-génération planifiée quotidiennement.
- Mise à jour du sitemap XML à chaque nouvelle rubrique, métadonnées et données structurées par page.

### Sauvegardes et maintenance

- Sauvegarde **quotidienne de la base** et **hebdomadaire des fichiers**, avec rétention de 30 jours.
- Copie des sauvegardes **hors du serveur d’hébergement**.
- **Test de restauration trimestriel** : une sauvegarde non restaurée n’est pas une sauvegarde.
- Surveillance des erreurs, des tâches planifiées (vérification des paiements d’ovations, optimisation des images) et de l’espace disque.
- Mises à jour de sécurité de l’application et des dépendances, sans modification des données confirmées.

### Formation

- **Deux sessions d’1 h 30** pour deux membres du Comité : saisie d’une édition, d’un talent, d’un média, d’un article et d’une candidature ; validation et clôture d’une édition.
- **Manuel de l’administrateur** existant, complété par des fiches courtes par module.
- **Enregistrement vidéo** des sessions, remis au Comité pour la formation des nouveaux membres.
- Accès en lecture seule aux statistiques pour le Comité.

---

## 8. Coût en qualité de partenaire — grille à arrêter

Les montants ci-dessous sont **à renseigner par NOCTAM Communication** ; ils ne sont pas fixés dans ce document. La grille est volontairement alignée sur les phases pour éviter de facturer des modules non livrés.

| Poste | Effort indicatif | Unité proposée | Coût partenaire |
|---|---|---|---|
| Phase 1a — Candidatures + accueil + pages légales (avant 11 janv.) | 10 j | Forfait phase | *à chiffrer* |
| Phase 1b — Éditions, talents, médiathèque, actualités (avant 31 janv.) | 15 j | Forfait phase | *à chiffrer* |
| Phase 2 — M1, M8, M10, M11, M12, M13 (avant 31 mars) | 11 j | Forfait phase | *à chiffrer* |
| Phase 3 — M6, M7 (avant juillet 2027) | 7 j + numérisation | Forfait phase | *à chiffrer* |
| Administration, rôles et sauvegardes (transverse) | 3 j | Intégré aux phases | *à préciser* |
| Formation de deux membres du Comité | 2 × 1 h 30 + support | Forfait | *à chiffrer* |
| Maintenance annuelle (mises à jour, sauvegardes, surveillance, correctifs) | — | Abonnement annuel | *à chiffrer* |
| Traduction anglaise | — | Fournie par le Comité | 0 si fournie |
| Hébergement o2switch | — | Abonnement existant, à confirmer | *à confirmer* |

**Modalité proposée :** forfait par phase, payable à la livraison de la phase, avec un plafond de jours révisé d’un commun accord si le Comité ajoute des contenus après la validation de la phase 0.

---

## 9. Ce que nous attendons du Comité

Checklist de démarrage (à retourner avec la validation de ce document) :

- [ ] Fiche officielle des chiffres 2026 : 115 candidats, 7 500 spectateurs, 3 300 000 FCFA de prix, 11 lauréats, 17 talents accompagnés — avec source.
- [ ] Texte de présentation mis à jour (4 éditions, bilan 2026, extension 2027 aux 14 communes).
- [ ] Texte explicatif de la page Ovation.
- [ ] Classement des médias : 2023-2025 d’un côté, 2026 par étape de l’autre.
- [ ] Dossier complet de l’édition 2026 : dates, lieux, thème, chiffres, parrains, partenaires, jurys, candidats, palmarès.
- [ ] Liste des talents 2026, photos et autorisations d’utilisation.
- [ ] Règlement 2027 et règlement 2026 en PDF archivable.
- [ ] Liens exacts des comptes officiels : Facebook, Instagram, TikTok, YouTube, chaîne WhatsApp.
- [ ] IDs des playlists YouTube (une pour 2023-2025, puis une par édition / étape).
- [ ] Photo ou vidéo de fond de l’accueil (version légère pour le web).
- [ ] Données légales : RCCM, IFU, directeur de la publication, crédits photo.
- [ ] Traduction anglaise des rubriques minimum.
- [ ] Dossier de presse, logos HD et contact presse.
- [ ] Désignation de deux membres à former et d’un validateur des contenus.
- [ ] Validation de l’arbitrage A3/A4 et du choix YouTube pour les vidéos.

---

## 10. Prochaines étapes immédiates

1. Une **séance de travail de 30 minutes** pour valider les quatre arbitrages du §1 et la grille de coûts du §8.
2. Réception du pack de données du Comité, au plus tard le **22 décembre** pour la phase 1a.
3. Mise en place de la structure `editions` / `talents` / `medias` et du formulaire M9.
4. Livraison de la phase 1a le **10 janvier 2027**, mise en ligne le **11 janvier**.
5. Déploiement et validation en production de l’optimisation de vitesse déjà réalisée (dépend de la remise en état de l’accès au serveur).

---

*Proposition établie à partir des deux documents transmis le 14 décembre 2026 : « Mise à jour du site existant » (volet 1) et « Cahier des charges des nouveaux modules » (volet 2).*
