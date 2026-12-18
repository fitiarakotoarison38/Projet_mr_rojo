# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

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

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
