# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTOARISON Mino Fitia Sylvanoh
**Numéro étudiant :** ETU004059
**Binôme avec :** RAZAFINDRAKOTO Aristide (ETU004143)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12 13h19 | Claude | Expliquer R2 et proposer une vérification SQL des chevauchements et fermetures | Adaptée | Ajout de la classe `Disponibilite` et utilisation de la condition arrivée < départ demandé et départ > arrivée demandée | Cas de l'énoncé identifiés; vérification dans le navigateur à faire | `d144903` |
| 2 | 18/12 15h31 | Claude | Mettre en œuvre R15 avec une transaction SQLite et l'appeler depuis la route de réservation | Gardée puis intégrée | Ajout de `ReservationSecurisee` et de `POST /reserver`, avec recalcul du devis côté serveur | Le code contient `BEGIN IMMEDIATE`, vérification, insertion, `COMMIT` et `ROLLBACK`; essai avec deux connexions à faire | `4e3a864` |
| 3 | 18/12 15h40 | Claude | Compléter les cas d'essai du journal pour R2, R8, R9, R10 et R15 | Gardée, à vérifier | Ajout des cas et résultats attendus dans le journal de bord individuel | Valeurs comparées aux jeux d'essai du TP; essais navigateur et concurrence à effectuer | `c62618d` |

## Bilan personnel (trois à cinq lignes)

1. Au début, l'IA a proposé une route qui ne traitait que R2. La relecture du TP a montré qu'il fallait aussi reprendre les contrôles et recalculer le devis lors de la réservation.
2. J'ai compris que `BEGIN IMMEDIATE` verrouille l'écriture avant le contrôle de disponibilité; la vérification et l'insertion doivent rester dans la même transaction.
3. Je peux expliquer R2 : deux séjours se chevauchent si l'arrivée de l'un est avant le départ de l'autre et son départ après l'arrivée de l'autre. Des bornes strictes permettent un départ et une arrivée le même jour.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
