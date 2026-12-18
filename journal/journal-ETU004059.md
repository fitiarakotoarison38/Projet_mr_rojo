# Journal de bord individuel

**Nom et prénom :** RAKOTOARISON Mino Fiita Sylvanoh
**Numéro étudiant :** ETU004059
**Binôme avec :** RAZAFINDRAKOTO Aristide (ETU004143)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h19 | 1 | Disponibilité (R2) | `d144903` | À renseigner | Ajout de la classe de disponibilité et de son contrôle SQL |
| 2 | 18/12 13h45 | 2 | Remise de longue durée (R8) | `e55fae7` | À renseigner | Classe de calcul ajoutée |
| 3 | 18/12 14h14 | 2 | Remise de fidélité (R9) | `afcddbb` | À renseigner | Calcul selon les séjours terminés du client |
| 4 | 18/12 14h28 | 2 | Choix de la remise la plus forte (R10) | `ec145ba` | À renseigner | Les remises ne se cumulent pas |
| 5 | 18/12 14h36 | 2 | Taxe de séjour (R11) | `4c8b8ae` | 2 adultes : 3 nuits = 12 000 Ar; 7 et 14 nuits = 28 000 Ar | Classe de calcul ajoutée |
| 6 | 18/12 14h40 | 2 | Acompte (R12) | `a8f0825` | 3 jours avant : net entier; 7 jours avant : 30 % arrondi au millier; acompte plafonné au net | Classe de calcul ajoutée |
| 7 | 18/12 15h29 | 3 | Route de réservation sûre (R15) |  | À vérifier | La route recalcule le devis; `BEGIN IMMEDIATE`, vérification de disponibilité et insertion sont réunis dans la transaction |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
