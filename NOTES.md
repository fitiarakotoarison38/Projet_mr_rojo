# Notes du binôme

**Binôme :** RAZAFINDRAKOTO Aristide (A) et RAKOTOARISON Mino Sylvanoh (B)
**Groupe / classe :** B/L3 

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | (R1, R3, R4) | (R2)|
| 2 | (R5 à R7) | (R8 à R12) |
| 3 | (R13, R14) | (R9, R15)|

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| R7 | Séjour du 23 au 24 décembre : le départ le 24 n'est pas une nuit | La nuit du 24 n'est pas comptée : minimum 3 nuits (haute saison), pas 5 | Essais `php -r` : 23 → 24 décembre donne 3, 24 → 25 décembre donne 5 |
| R13 | Annulation la veille du départ (13 janvier), puis le jour du départ (14 janvier) | La veille : acceptée, pénalité 100 % (arrivée dépassée). Le jour du départ : refusée (séjour terminé) | Essais `curl` : 13 janvier accepté, 14 et 20 janvier refusés |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
## Table de décision de l'annulation (R13, R14)

Jours = date d'annulation → date d'arrivée. Saison = celle de la **nuit d'arrivée** uniquement.

| Palier | Jours avant l'arrivée (arrivée hors haute saison) | Jours avant l'arrivée (arrivée en haute saison, ×2) | Pénalité (% du net) | Cas de test (limites) |
|---|---|---|---|---|
| 1 | 14 ou plus | 28 ou plus | 0 % | 14 jours ; 28 jours |
| 2 | 7 à 13 | 14 à 27 | 30 % | 13 et 7 jours ; 27 et 14 jours |
| 3 | 2 à 6 | 4 à 13 | 70 % | 6 et 2 jours ; 13 et 4 jours |
| 4 | 0 ou 1, ou arrivée dépassée | 0 à 3, ou arrivée dépassée | 100 % | 1 et 0 jour ; 3 et 0 jour |

Pénalité = net × pourcentage / 100, arrondie à l'ariary le plus proche (0,5 vers le haut).
Remboursement = max(0, versé − pénalité). Reste dû = max(0, pénalité − versé).

## Réponses aux questions

1. Deux séjours se chevauchent si l'arrivée du premier est avant le départ du second **et** si son départ est après l'arrivée du second : `arrivee1 < depart2 && depart1 > arrivee2`. Les comparaisons strictes autorisent un départ et une arrivée le même jour.
2. Le jour du départ n'est pas une nuit occupée. Par exemple, un client quitte le bungalow le matin et l'équipe le nettoie avant l'arrivée du client suivant le même jour. Les deux séjours n'ont donc aucune nuit en commun.
3. Dans l'exemple C, la remise de fidélité est applicable, mais elle est plus faible que la remise de longue durée : R10 retient seulement la plus forte (10 %, pas 10 % + 8 %). Dans l'exemple E, la fidélité n'est pas applicable du tout, car au moins une nuit est en haute saison (R9).
4. La taxe est de 2 000 Ar par adulte et par nuit, pour les sept premières nuits seulement. Avec deux adultes, elle atteint `2 000 × 2 × 7 = 28 000 Ar`; les nuits suivantes ne sont pas taxées.
5. Le seuil est déterminé par la saison de la nuit d'arrivée. Le 14 juillet est hors haute saison : 13 jours avant, la pénalité est de 30 %. Le 15 juillet est en haute saison : les seuils sont doublés, donc 13 jours avant tombe dans le palier de 4 à 13 jours, soit 70 %.
6. Une suppression physique ferait perdre l'historique de la réservation, notamment son statut et sa date d'annulation, ainsi que les montants de pénalité et de remboursement. Il faut conserver la ligne et la passer au statut `ANNULEE`.
7. Sans verrou : A vérifie et voit le bungalow libre; B vérifie avant l'insertion de A et le voit aussi libre; A insère; B insère à son tour : doublon. Avec `BEGIN IMMEDIATE`, A obtient le verrou d'écriture avant sa vérification. B ne peut pas faire sa vérification concurrente : selon le délai d'attente SQLite, sa transaction attend ou reçoit une erreur « base occupée ». Si elle reprend après le commit de A, elle voit la réservation confirmée et doit la refuser.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
