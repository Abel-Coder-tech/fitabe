# SITE OFFICIEL FITABE.COM

# FITAB : Cahier des charges unique

## Proposition de mise à jour et d’extension de fitabe.com

| | |
|---|---|
| **Émetteur** | NOCTAM Communication |
| **Destinataire** | Comité d’Organisation du FITAB, à l’attention de M. SOBUR Babatundé EYISSE |
| **Date** | 15 décembre 2026 |
| **Objet** | Mise à jour du site existant et nouveaux modules : faisabilité, solution technique, délais, coût partenaire, hébergement et formation |
| **Documents sources** | Les deux documents transmis le 14 décembre 2026 (« Mise à jour du site existant » et « Cahier des charges des nouveaux modules ») sont fusionnés dans le présent cahier, qui fait foi. |

---

## 1. OBJET, PÉRIMÈTRE ET PRINCIPES DIRECTEURS

### 1.1 Objectif

Faire de **fitabe.com** le site officiel du FITAB qui dit exactement la même chose que les rapports officiels, et en faire la **mémoire vivante et traçable** du festival : quatre éditions (2023 à 2026) réunies, une cinquième édition en 2027 étendue aux 14 communes de l’Ouémé-Plateau, chaque édition avec son dossier permanent, chaque talent avec sa fiche, rien ne se supprimant, et toute personne (public, partenaire, institution, journaliste, au Bénin comme à l’étranger) retrouvant en quelques clics ce qui a été fait chaque année.

### 1.2 Principes retenus

- **Une seule source de vérité.** Les chiffres du bilan, les dates d’ouverture des candidatures, les textes de l’accueil et les statuts des éditions ne sont plus écrits en dur dans les pages : ils sont saisis une seule fois dans l’administration, puis réutilisés partout (accueil, dossiers d’édition, rapports, partage social). C’est la condition pour qu’un journaliste ou une institution compare le site aux rapports officiels sans trouver d’écart.
- **Rien ne se supprime.** Un contenu change de statut (`en_cours`, `close`, `archivee`) ; une édition close passe en lecture seule.
- **Adresse fixe par contenu.** Slug stable : `/editions/2026`, `/editions/origines-2023-2025`, `/talents/covi-armanda`, `/actualites/{slug}`. Un lien partagé fonctionne toujours.
- **Mobile d’abord.** Images WebP redimensionnées, chargement différé, vidéos en lecture intégrée, aucune page lourde au premier affichage.
- **Bilingue.** Dossiers `lang/fr` et `lang/en`, sélecteur FR/EN mémorisé, repli sur le français pour les contenus non encore traduits.
- **Charte conservée.** Braise, bronze et crème, comme le site actuel, sans changement d’identité visuelle.
- **Saisie simple par le Comité.** Formulaires d’administration avec champs datés, listes déroulantes et bibliothèque d’images ; aucun code à écrire pour le Comité.

### 1.3 Arbitrages à valider avec le Comité

1. **Boutons de l’accueil.** Les demandes initiales veulent à la fois transformer « Découvrir le festival » en appel aux candidatures et remplacer « Offrir une ovation » par « Revivre l’édition 2026 ». Nous proposons **deux boutons distincts** : « Candidater » (libellé piloté par la date du 11 janvier) et « Revivre l’édition 2026 ». L’accès à l’ovation reste disponible dans le menu et sur la page Ovation.
2. **Chiffres.** Remplacer « 30 000 spectateurs visés » par « plus de 7 500 spectateurs en 2026 » change la nature de l’information (annonce → bilan). Le Comité doit fournir la **fiche de chiffres officielle avec sa source**, afin qu’aucune page, aucun partage social et aucun rapport ne garde l’ancien chiffre.
3. **Vidéos.** Les vidéos prévues par édition et par étape seront **hébergées sur la chaîne YouTube officielle** et intégrées en lecture intégrée, plutôt que stockées sur l’hébergement : c’est plus rapide sur mobile, cela évite de saturer le disque et cela garantit que le classement sur le site reste le même que sur YouTube.
4. **Validation des contenus.** Une édition clôturée devenant en lecture seule, le Comité doit désigner une personne habilitée à la clôturer et à valider les chiffres publiés.

### 1.4 Échéances générales

| Phase | Échéance |
|---|---|
| Phase 0 : cadrage | 22 décembre 2026 |
| Phase 1a : urgent (candidatures et accueil) | Mise en ligne le **11 janvier 2027** |
| Phase 1b : mémoire (éditions, talents, médias, actualités) | **31 janvier 2027** |
| Phase 2 : ouverture | **31 mars 2027** |
| Phase 3 : héritage et patrimoine | Avant les présélections de **juillet 2027** |

---

## 2. CE QUI EXISTE DÉJÀ ET QUE NOUS RÉUTILISERONS

Le site n’est pas à reconstruire : il est construit sur **Laravel 12 / PHP 8.2 / MySQL**, avec une administration déjà sécurisée. La plupart des nouveaux modules sont des **extensions** de ce qui est en place, pas des projets neufs.

| Existant | Réutilisation | Travail nécessaire |
|---|---|---|
| Table `parametres` (textes de l’accueil, dates de vote, libellés) | Source unique des chiffres A1 à A9, des dates d’ouverture/fermeture, des libellés de boutons et de l’e-mail officiel | Ajouter les chiffres de bilan, les dates de candidature, les liens réseaux |
| Table `resultats` (déjà indexée par `annee_edition`, avec publication) | Base du dossier permanent par édition (M2) | Ajouter fiche d’identité, étapes, jurys, palmarès, rapports PDF, statut de clôture |
| Table `candidats` (photo, catégorie, notes de jury, places) | Base de la base des talents (M3) | Ajouter parcours par étape, statut, rang, prix, suivi 12 mois, slug permanent ; **arrêter la suppression des candidats entre les étapes** |
| Table `medias` (photos et vidéos) | Base de la médiathèque (M4 / MD1 à MD4) | Ajouter `edition_id`, `etape`, `talent_id`, légende, date, crédit photo ; rattacher les médias existants aux périodes |
| `partenaires` et `soutiens` | Partenaires par édition (M8) | Ajouter `edition_id` et le type (institutionnel, officiel, média) |
| Formulaire de contact public + table `contacts` | C6 est **déjà en place** | Changer le destinataire en `fitabe26@gmail.com` et vérifier la boîte |
| `subscribers` + route `/newsletter` | M13 est **partiellement en place** | Ajouter le lien WhatsApp et une page d’inscription claire |
| Système de votes / ovations sécurisé (vérification FedaPay, confirmation atomique, audit quotidien) | Page Ovation (O1 à O3) | Renommer le bouton, ajouter le texte explicatif, **ne pas modifier le mécanisme de paiement sans tests** |
| Administration avec rôles `super_admin` et `editor` | « Administrateur / rédacteur » demandés | Mapping des droits : rédacteur = saisie, administrateur = validation et clôture |
| Sitemap XML, métadonnées, données structurées, cache HTTP, compression, images WebP | T1, T2, T3 | Compléter les métadonnées par page et ajouter les nouvelles routes au sitemap |

**C6 et T1 sont donc déjà traités pour l’essentiel** : ils nécessitent une vérification et un réglage, pas un développement.

---

## 3. ARCHITECTURE PROPOSÉE

Toutes les évolutions du modèle de données sont **additives** : aucune migration destructive, aucune donnée existante réécrite ni effacée.

| Table / champ | Finalité | Modules |
|---|---|---|
| `editions` : `annee`, `slug`, `statut`, dates, lieux, thème, chiffres clés, `rapport_pdf` | Dossier permanent par édition + espace des origines | M2 |
| `talents` + `talent_editions` : `etape`, `statut`, `rang`, `note`, `prix`, `accompagnement_12_mois` | Parcours complet, sans suppression | M3 |
| `medias` : `edition_id`, `etape`, `talent_id`, `legende`, `date`, `credit`, `type` | Classement par édition et par étape | M4, MD1 à MD4 |
| `articles` : `titre`, `slug`, `categorie`, `contenu`, `date_publication`, `statut` | Actualités et archives | M5 |
| `candidatures` : catégorie, commune, contacts, pièces, consentements, `statut` | Formulaire 2027, ouverture/fermeture automatiques | M9 |
| `jurys`, `palmares`, `presse`, `documents` | Contenus d’édition vérifiables | M2, M10, M11 |
| `edition_partenaires` (table pivot) | Partenaires rattachés à leur édition | M8 |
| `parametres` : chiffres de bilan, dates, e-mail officiel, liens réseaux | Source unique des textes et des chiffres | Accueil, contact, pages légales |

Les anciennes valeurs d’annonce peuvent être conservées dans un champ d’archive séparé si le Comité le souhaite.

---

## 4. CAHIER DES CHARGES UNIFIÉ

Les références d’origine sont conservées entre parenthèses pour la traçabilité avec les documents transmis. `NAV` désigne les demandes de menu du premier document, afin de les distinguer du module M1 « Le FITAB ».

### 4.1 Accueil et chiffres officiels

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| A1 | Badge « FITAB 2027 · 5e édition » | Libellé piloté depuis `parametres` | Possible | 1a |
| A2 | Titre et sous-titre inchangés | Aucune modification | Possible | Sans objet |
| A3 | « Candidatures dès le 11 janvier 2027 », puis « Candidater à la 5e édition » | Bascule automatique à la date définie dans l’administration ; lien vers M9 | Possible | 1a |
| A4 | « Revivre l’édition 2026 » | Nouveau lien vers `/editions/2026` ; ovation déplacée dans le menu (voir arbitrage 1) | Possible | 1a |
| A5 | « 115 candidats en 2026 » | Chiffre saisi dans `parametres`, avec source | Possible | 1a |
| A6 | « + de 7 500 spectateurs en 2026 » | Remplacement du chiffre d’annonce | Possible | 1a |
| A7 | 6 catégories conservées | Aucune modification | Possible | Sans objet |
| A8 | « 3 300 000 FCFA de prix remis en 2026 » | Chiffre saisi dans `parametres` | Possible | 1a |
| A9 | Ajouter « 11 lauréats » et « 17 talents accompagnés 12 mois » | Bloc de chiffres étendu à 6 valeurs, piloté depuis l’administration | Possible | 1a |
| A10 | Photo ou courte vidéo muette en boucle de la Grande Finale | Photo WebP légère recommandée ; si vidéo : fichier compressé, `muted`, `loop`, `poster`, désactivé sur réseau faible et `prefers-reduced-motion`. Fichier fourni par le Comité | Possible avec adaptation | 1a / 1b |
| A11 | Texte de présentation (4 éditions, bilan 2026, extension 2027 aux 14 communes) | Texte fourni par le Comité, saisi dans `parametres` | Possible | 1a |

### 4.2 Navigation

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| NAV1 (M1 du 1er document) | Entrée « Candidater » visible immédiatement | Page d’attente avec compte à rebours jusqu’au 11 janvier, puis lien vers M9 | Possible | 1a |
| NAV2 (M2 du 1er document) | Menu complet : Le FITAB, Éditions, Talents, Médiathèque, Actualités, Héritage, Partenaires, Candidater, Contact | Nouveau menu activé au fur et à mesure que les rubriques sont prêtes | Possible | 1b → 2 |

### 4.3 Éditions

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| M2 | Espace unique « Les origines · 2023-2025 (STAPB) » puis un dossier permanent par édition à partir de 2026 | Page des origines + modèle de page identique pour chaque édition, rempli depuis l’administration | Possible | 1b |
| M2 | Fiche d’identité, parrainage, partenaires, jurys par étape et catégorie, étapes, palmarès, revue de presse, rapport PDF | Extension de `resultats` déjà indexés par année ; tables `editions`, `jurys`, `palmares`, `presse`, `documents` | Possible | 1b |
| M2 | Clôture d’une édition : lecture seule | Champ `statut` (`en_cours`, `close`, `archivee`) ; aucune suppression | Possible | 1b |
| M2 | Page d’accueil « Éditions » : carte des origines puis cartes des éditions | Liste générée depuis la table `editions` | Possible | 1b |

### 4.4 Talents

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| M3 | Fiche talent : nom ou nom de scène, photo, catégorie, commune, édition(s), présentation | Extension de `candidats` + slug permanent | Possible | 1b |
| M3 | Parcours : statut à chaque étape, rang, note, prix, suivi 12 mois | Table `talent_editions` ; listes générées automatiquement (« Lauréats 2026 », « Demi-finalistes 2026 »…) | Possible avec adaptation | 1b |
| M3 | Filtres par édition, catégorie, étape et statut ; page « Ils sont passés par le FITAB » | Filtres en page, sans recréer de page à chaque édition | Possible | 1b |
| O3 | Lien de chaque talent vers la page Ovation | Réalisé après M3 | Possible avec adaptation | 2 |

### 4.5 Médiathèque

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| MD1 / M4 | Un espace pour 2023-2025, puis un espace par édition à partir de 2026 | Champs `edition_id` et rattachement des médias existants aux périodes (classement fourni par le Comité) | Possible | 1b |
| MD2 / M4 | Classement par étape à partir de 2026 : présélections, tournée et formation, demi-finales, Grande Finale, cérémonies | Champ `etape` et filtres | Possible | 1b |
| M4 | Rattachement facultatif d’un média à un talent et à une catégorie | Champs `talent_id`, `categorie` | Possible | 1b |
| MD3 / M4 | Playlists YouTube : une pour 2023-2025, puis une par édition et par étape | Intégration des IDs fournis par le Comité dans la bonne édition | Possible | 1b |
| MD4 / M4 | Légende courte, date et crédit du photographe sous chaque image | Champs ajoutés au formulaire d’administration et affichés | Possible | 1b |

### 4.6 Actualités

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| M5 | Articles datés avec photo, texte et vidéo ; catégories FITAB, Talents, Culture et patrimoine, Partenaires, Communiqués | Table `articles` avec catégories et slug | Possible | 1b |
| M5 | Archives par mois et par année ; aucun article supprimé | Statut `archivee`, pas de suppression | Possible | 1b |
| M5 | Partage en un clic WhatsApp et Facebook | Boutons de partage avec image d’aperçu dédiée | Possible | 1b |

### 4.7 Candidatures en ligne

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| M9 | Formulaire par catégorie : identité, commune, contacts, catégorie, présentation, photo, lien vidéo, pièces | Formulaire Laravel avec validation serveur et dépôt sécurisé des fichiers | Possible | 1a |
| M9 | Acceptation du règlement et du droit à l’image ; autorisation parentale pour les mineurs | Cases à cocher obligatoires, texte horodaté et conservé | Possible | 1a |
| M9 | Accusé de réception automatique par e-mail | E-mail envoyé après validation, avec récapitulatif | Possible | 1a |
| M9 | Tableau de suivi et export Excel pour le Comité | Administration dédiée, filtres et export | Possible | 1a |
| M9 | Ouverture et fermeture automatiques aux dates fixées (11 janvier → 30 avril 2027) | Dates pilotées depuis `parametres`, contrôle serveur à chaque envoi | Possible | 1a |

### 4.8 Ovation

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| O1 | Conserver la page, renommer le bouton « Offrir une ovation à un talent », retirer le bouton de l’accueil | Accès déplacé dans le menu et le pied de page | Possible | 1a |
| O2 | Texte explicatif en haut de la page | Texte fourni par le Comité, saisi dans `parametres` | Possible | 1a |
| O3 | Lien vers les fiches talents | Voir §4.4 | Possible avec adaptation | 2 |

### 4.9 Contact et coordonnées

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| C1 | Afficher `fitabe26@gmail.com` | Adresse configurée comme affichage et comme destinataire du formulaire | Possible | 1a |
| C2 | « Siège : Agbokou, Maison Okéké, Porto-Novo, Bénin » | Mise à jour des mentions dans le pied de page et la page Contact | Possible | 1a |
| C3 | Orthographe officielle : « Théâtre, Danse, Musique, Percussions, Arts visuels, Stylisme-Modélisme » | Mise à jour des libellés | Possible | 1a |
| C4 | Année du copyright automatique | Déjà en place : `{{ date('Y') }}` | Déjà fait | Sans objet |
| C5 | Vérifier les comptes officiels (Facebook, Instagram, TikTok, YouTube) | Liens exacts fournis par le Comité, contrôlés un par un | Possible | 1a |
| C6 | Formulaire de contact (nom, e-mail, objet, message) vers `fitabe26@gmail.com` | Déjà en place ; reconfiguration du destinataire et test d’envoi | Déjà fait | 1a |

### 4.10 Pages légales, transparence et rapports

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| L1 | Règlement de la 5e édition + règlement 2026 archivé téléchargeable | Deux PDF fournis par le Comité | Possible | 1a |
| L2 | Mentions légales : éditeur STRATÈGE MEDIA EVENTS (RCCM RB/COT/19/A 52603, IFU 02017100049059), directeur de la publication, hébergeur, crédits photo | Données à fournir par le Comité | Possible | 1a |
| L3 | Confidentialité : données des candidats, droit à l’image, règle pour les mineurs | Rédaction à partir des éléments fournis ; validation juridique recommandée | Possible | 1a |
| L4 | CGU adaptées aux candidatures et aux ovations | Relecture et mise à jour | Possible | 1a |
| M11 | Rapports officiels publics par édition + bilan d’impact | PDF liés au dossier d’édition | Possible | 2 |

### 4.11 Le FITAB, partenaires, presse et héritage

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| M1 | Le FITAB : frise depuis 2023, vision « Révéler · Valoriser · Rayonner », copromoteurs et Comité d’Organisation | Page unique avec liens vers les dossiers d’édition ; réutilise les contenus existants | Possible | 2 |
| M8 | Logos des partenaires par édition (institutionnels, officiels, médias) | Table pivot `edition_partenaires` | Possible | 2 |
| M8 | Page « Devenir partenaire » : chiffres d’impact, dossier à télécharger, formulaire | Page dédiée avec formulaire et PDF | Possible | 2 |
| M10 | Espace presse : communiqués datés, dossier de presse, logos et photos HD, contact presse | Réutilise le module Actualités + téléchargements | Possible | 2 |
| M6 | Héritage : Troupe TOWAKONOU, MISTER OKÉKÉ, archives, chronologie, galerie par décennie | Galerie et documents numérisés ; la qualité dépend des archives fournies | Possible avec adaptation | 3 |
| M7 | Porto-Novo capitale culturelle : histoire, musées, monuments, traditions, patrimoine des 14 communes, carte interactive | Fiches lieux avec photo, texte, adresse, carte et sources vérifiées | Possible avec adaptation | 3 |

### 4.12 Multilingue et inscription aux nouvelles

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| M12 | Sélecteur FR / EN ; au minimum Accueil, Le FITAB, Éditions, Partenaires, Contact | Dossiers `lang/fr` et `lang/en`, choix mémorisé, repli français ; traduction fournie par le Comité | Possible avec adaptation | 2 |
| M13 | Inscription par e-mail et lien vers la chaîne WhatsApp officielle | Extension de `subscribers` + lien WhatsApp | Possible | 2 |

### 4.13 Technique, référencement et statistiques

| Réf. | Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|---|
| T1 | Vitesse sur téléphone : images compressées, chargement progressif | **En cours de déploiement** : variantes WebP, chargement différé, budget de génération par requête, cache des paramètres ; validation en production après accès au serveur | Possible | 1a |
| T2 | Image d’aperçu et description propres pour chaque page (WhatsApp, Facebook) | Balises Open Graph et Twitter par page, avec image par défaut ; à compléter pour les nouvelles rubriques | Possible | 1b |
| T3 | Titre et description par page, inscription dans Google Search Console | Métadonnées gérées dans l’administration, fichier de vérification à déposer, accès Google à fournir | Possible | 1b |
| T4 | Statistiques de visite (pages vues, provenance) accessibles au Comité | Tableau de bord de statistiques respectant la vie privée, accès en lecture seule | Possible avec adaptation | 2 |

### 4.14 Espace d’administration transverse

| Exigence retenue | Solution proposée | Faisabilité | Phase |
|---|---|---|---|
| Comptes nominatifs avec droits différents (administrateur, rédacteur) | Rôles `super_admin` / `editor` existants ; rédacteur = saisie, administrateur = validation et clôture | Possible | 1 |
| Saisie par formulaires simples : édition, talent, média, article, partenaire, candidature | Formulaires dédiés avec bibliothèque d’images et champs datés | Possible | 1 |
| Sauvegarde automatique régulière du site et des données | Tâches planifiées quotidiennes et hebdomadaires (voir §7) | Possible | 1 |
| Formation de deux membres du Comité | Deux sessions de 2 h + manuel et fiches (voir §7) | Possible | 1 |

---

## 5. SYNTHÈSE DES MODULES ET CHARGES

Les efforts indiqués sont des ordres de grandeur à valider après la séance de cadrage et la réception des contenus. Le coût partenaire est présenté en §8.

| Module | Faisabilité | Phase / échéance | Effort indicatif |
|---|---|---|---|
| M1 : Le FITAB | Possible | Phase 2 : 31 mars | 2 j |
| M2 : Éditions | Possible | Phase 1 : 31 janvier | 6 j |
| M3 : Talents | Possible avec adaptation | Phase 1 : 31 janvier | 5 j |
| M4 : Médiathèque | Possible | Phase 1 : 31 janvier | 3 j |
| M5 : Actualités | Possible | Phase 1 : 31 janvier | 3 j |
| M6 : Héritage TOWAKONOU / MISTER OKÉKÉ | Possible avec adaptation | Phase 3 : avant juillet 2027 | 3 j + numérisation |
| M7 : Porto-Novo capitale culturelle | Possible avec adaptation | Phase 3 : avant juillet 2027 | 4 j |
| M8 : Partenaires | Possible | Phase 2 : 31 mars | 2 j |
| M9 : Candidatures en ligne | Possible | Phase 1 : en ligne le 11 janvier | 8 j |
| M10 : Espace presse | Possible | Phase 2 : 31 mars | 2 j |
| M11 : Rapports et transparence | Possible | Phase 2 : 31 mars | 1,5 j |
| M12 : Version anglaise | Possible avec adaptation | Phase 2 : 31 mars | 3 j hors traduction |
| M13 : Inscription aux nouvelles | Possible | Phase 2 : 31 mars | 0,5 j |
| Espace d’administration | Possible | Transverse : Phase 1 | 3 j |

**Total indicatif Phase 1 : environ 25 jours-homme**, dont 8 pour M9. Ce chiffre suppose que les contenus du Comité arrivent avant le 22 décembre pour la phase 1a et avant le 5 janvier pour la suite.

---

## 6. CALENDRIER PROPOSÉ

| Phase | Période | Livrables | Condition de réussite |
|---|---|---|---|
| **0 : Cadrage** | 15 → 22 décembre 2026 | Validation des arbitrages, grille de saisie des chiffres et des médias, préparation des structures | Réception du pack de données du Comité |
| **1a : Urgent** | 22 décembre → 10 janvier 2027 | M9 en ligne, accueil corrigé (A1 à A9, A11), menu « Candidater », pages légales 2027, e-mail et réseaux corrigés (C1 à C5), O1 à O2, T1 validé en production | Règlement 2027, textes, chiffres officiels et liens réseaux reçus avant le **22 décembre** |
| **1b : Mémoire** | 11 → 31 janvier 2027 | M2, M3, M4, M5, T2, T3 : origines 2023-2025 et dossier 2026 remplis | Dossier 2026 complet, listes de talents et médias classés reçus avant le **5 janvier** |
| **2 : Ouverture** | 1er février → 31 mars 2027 | M1, M8, M10, M11, M12, M13 | Textes, traduction anglaise, dossier de presse et rapports PDF fournis |
| **3 : Héritage** | Avant les présélections de juillet 2027 | M6 et M7 | Archives et sources historiques fournies |

Le calendrier est compatible avec les échéances demandées, à une condition : les contenus du Comité doivent arriver aux dates indiquées. Sans contenu, la structure technique peut être prête mais les pages resteront vides.

---

## 7. HÉBERGEMENT, SAUVEGARDES, MAINTENANCE, FORMATION

### Hébergement

- L’hébergement actuel (**o2switch**, mutualisé, disque NVMe, PHP 8.2, MySQL) est suffisant pour les images optimisées, la base de données et les PDF.
- Les **vidéos ne sont pas stockées sur l’hébergement** : elles restent sur YouTube et sont intégrées en lecture intégrée. Cela évite la saturation du disque et améliore nettement le chargement sur mobile.
- Les images sont servies en **WebP redimensionné** avec conservation des originaux, génération à la volée limitée et commande de pré-génération planifiée quotidiennement.
- Le sitemap XML est mis à jour à chaque nouvelle rubrique ; métadonnées et données structurées sont générées par page.

### Sauvegardes et maintenance

- Sauvegarde **quotidienne de la base** et **hebdomadaire des fichiers**, avec rétention de 30 jours.
- Copie des sauvegardes **hors du serveur d’hébergement**.
- **Test de restauration trimestriel** : une sauvegarde non restaurée n’est pas une sauvegarde.
- Surveillance des erreurs, des tâches planifiées (vérification des paiements d’ovations, optimisation des images) et de l’espace disque.
- Mises à jour de sécurité de l’application et des dépendances, sans modification des données confirmées.

### Formation

- **Deux sessions de 2 h** pour deux membres du Comité : saisie d’une édition, d’un talent, d’un média, d’un article et d’une candidature ; validation et clôture d’une édition.
- **Manuel de l’administrateur** existant, complété par des fiches courtes par module.
- **Accès en lecture seule aux statistiques** pour le Comité.

---

## 8. COÛT EN QUALITÉ DE PARTENAIRE : GRILLE À ARRÊTER

Les montants ci-dessous sont à renseigner par NOCTAM Communication ; ils ne sont pas fixés dans ce document. La grille est volontairement alignée sur les phases pour éviter de facturer des modules non livrés.

| Poste | Effort indicatif | Unité proposée | Coût partenaire |
|---|---|---|---|
| Phase 1a : Candidatures + accueil + pages légales (avant 11 janv.) | 10 j | Forfait phase | À chiffrer |
| Phase 1b : Éditions, talents, médiathèque, actualités (avant 31 janv.) | 15 j | Forfait phase | À chiffrer |
| Phase 2 : M1, M8, M10, M11, M12, M13 (avant 31 mars) | 11 j | Forfait phase | À chiffrer |
| Phase 3 : M6, M7 (avant juillet 2027) | 7 j + numérisation | Forfait phase | À chiffrer |
| Administration, rôles et sauvegardes (transverse) | 3 j | Intégré aux phases | À préciser |
| Formation de deux membres du Comité | 2 × 2 h + support | Forfait | Offert |
| Maintenance annuelle (mises à jour, sauvegardes, surveillance, correctifs) | Sans objet | Abonnement annuel | À chiffrer |
| Traduction anglaise | Sans objet | Fournie par le Comité | 0 si fournie |
| Hébergement o2switch | Sans objet | Abonnement existant | À confirmer |

**Modalité proposée :** forfait par phase, payable à la livraison de la phase, avec un plafond de jours révisé d’un commun accord si le Comité ajoute des contenus après la validation de la phase 0.

---

## 9. CE QUE NOUS ATTENDONS DU COMITÉ

Checklist de démarrage, à retourner avec la validation du présent cahier :

- ☐ Fiche officielle des chiffres 2026 : 115 candidats, 7 500 spectateurs, 3 300 000 FCFA de prix, 11 lauréats, 17 talents accompagnés, avec source.
- ☐ Texte de présentation mis à jour (4 éditions, bilan 2026, extension 2027 aux 14 communes).
- ☐ Texte explicatif de la page Ovation.
- ☐ Classement des médias : 2023-2025 d’un côté, 2026 par étape de l’autre.
- ☐ Dossier complet de l’édition 2026 : dates, lieux, thème, chiffres, parrains, partenaires, jurys, candidats, palmarès.
- ☐ Liste des talents 2026, photos et autorisations d’utilisation.
- ☐ Règlement 2027 et règlement 2026 en PDF archivable.
- ☐ Liens exacts des comptes officiels : Facebook, Instagram, TikTok, YouTube, chaîne WhatsApp.
- ☐ IDs des playlists YouTube (une pour 2023-2025, puis une par édition et par étape).
- ☐ Photo ou vidéo de fond de l’accueil (version légère pour le web).
- ☐ Données légales : RCCM, IFU, directeur de la publication, crédits photo.
- ☐ Traduction anglaise des rubriques minimum.
- ☐ Dossier de presse, logos HD et contact presse.
- ☐ Désignation de deux membres à former et d’un validateur des contenus.
- ☐ Validation de l’arbitrage des boutons de l’accueil et du choix YouTube pour les vidéos.

---

## 10. VALIDATION

Le présent cahier des charges unique remplace les deux documents transmis le 14 décembre 2026. Il sera annexé à la convention de partenariat après validation des arbitrages, de la grille de coûts et du calendrier.

**Pour NOCTAM Communication**

Amos AHOUANVOEKE
Directeur · Partenaire technique du FITAB

---

*Cahier établi à partir des documents transmis le 14 décembre 2026 : « Mise à jour du site existant » et « Cahier des charges des nouveaux modules », fusionnés en un seul document.*
