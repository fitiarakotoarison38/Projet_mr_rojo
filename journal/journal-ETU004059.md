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
| 1 | 18/12 13h19 | 1 | Disponibilité (R2) | `d144903` | À tester (date simulée 2026-12-18) : Ylang 14→16 janv. : refus (occupé); 13→15 janv. : refus (chevauchement); 16→18 janv. : accepté (départ et arrivée le même jour); Vanille 2→4 mars : refus (fermeture); 27 févr.→1er mars et 8→10 mars : acceptés (bornes de fermeture) | Vérifie les chevauchements et les périodes de fermeture |
| 2 | 18/12 13h45 | 2 | Remise de longue durée (R8) | `e55fae7` | À tester (date simulée 2026-12-18) : Vanille 10→16 février, 6 nuits, aucune remise; 10→17 février, 7 nuits, 10 % (133 200 Ar); 10→24 février, 14 nuits, 15 % (399 600 Ar) | Séjours en basse saison; montants calculés sur les prix de nuit avec majoration du week-end |
| 3 | 18/12 14h14 | 2 | Remise de fidélité (R9) | `afcddbb` | À tester (date simulée 2026-12-18) : Vanille 8→13 févr., `faly@exemple.mg` : fidélité 8 %, 74 880 Ar; même séjour, `rakoto@exemple.mg` : fidélité 5 %, 46 800 Ar; séjour du 13→18 juillet avec Faly : aucune fidélité (haute saison) | Vérifie le nombre de séjours terminés et l’exclusion en haute saison |
| 4 | 18/12 14h28 | 2 | Choix de la remise la plus forte (R10) | `ec145ba` | À tester (date simulée 2026-12-18) : Vanille 8→15 févr., Faly : remise longue durée 10 % (133 200 Ar) retenue au lieu de la fidélité 8 %; vérifier que les deux remises ne s’additionnent pas | La remise de longue durée est supérieure; résultat attendu : 10 %, pas 18 % |
| 5 | 18/12 14h36 | 2 | Taxe de séjour (R11) | `4c8b8ae` | 2 adultes : 3 nuits = 12 000 Ar; 7 et 14 nuits = 28 000 Ar | Classe de calcul ajoutée |
| 6 | 18/12 14h40 | 2 | Acompte (R12) | `a8f0825` | 3 jours avant : net entier; 7 jours avant : 30 % arrondi au millier; acompte plafonné au net | Classe de calcul ajoutée |
| 7 | 18/12 15h29 | 3 | Route de réservation sûre (R15) | `4e3a864` | À tester avec deux connexions : réserver simultanément le même bungalow et les mêmes dates; la première réservation aboutit, la seconde est refusée après la vérification dans la transaction | Confirmer que le script `concurrence.php` démontre le verrou `BEGIN IMMEDIATE` et empêche le doublon |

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
