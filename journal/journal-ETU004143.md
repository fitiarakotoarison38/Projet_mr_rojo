# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RAZAFINDRAKOTO Aristide
**Numéro étudiant :** ETU004143
**Binôme avec :** RAKOTOARISON Mino Fitia Sylvanoh (ETU004059)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h40 | 1 | Validation des dates (R1) | `d137c3b` | 30 février, `2027-2-5`, départ = arrivée, arrivée dans le passé : refus ; arrivée le jour même et séjour normal : accepté | Seule la date invalide s'affiche ; les autres refus de R1 restent cumulables |
| 2 | 18/12 14h05 | 1 | Contrôle de la durée (30 nuits au plus) et d'un adulte au moins (R4) | `d752174` | 31 nuits : refus ; 30 nuits : accepté ; 0 adulte : refus ; 31 nuits + 0 adulte : deux refus | Exactement 30 nuits est accepté (`> 30`) ; le jour du départ n'est pas une nuit |
| 3 | 18/12 14h20 | 1 | Contrôle de capacité : adultes + ⌈enfants/2⌉ (R3) | `<0a5daa5>` | Ylang 2/1 : refus ; Vanille 2/4 : accepté ; Vanille 2/5 : refus ; Ylang 1/3 : refus ; Ylang 1/2 : accepté | Arrondi supérieur avec `intdiv($enfants + 1, 2)`, sans nombre à virgule |
| 4 | 18/12 14h50 | 1 | Route `POST /devis` : branchement des contrôles R1, R3, R4 et affichage des refus | `<dd47e59>` | 9 essais avec `curl` (capacité, adulte, date invalide, départ = arrivée, 31 nuits, arrivée passée, bungalow inexistant, cas accepté) | Les refus de dates s'affichent seuls ; durée, adulte et capacité se cumulent |
| 5 | 18/12 15h10 | 2 | Saison de chaque nuit (R5) | `<eb9ddb3>` | 15 dates aux bornes : 30 avril, 1er mai, 14 et 15 juillet, 15 et 16 septembre, 30 novembre, 1er et 14 décembre, 15 et 31 décembre, 1er et 5 et 6 janvier | Haute saison de fin d'année : `ou` et non `et`, car elle traverse le 1er janvier |
| 6 | 18/12 15h30 | 2 | Prix d'une nuit : saison × week-end, arrondi en entiers (R6) | `<184667b>` | Vanille jeudi 4 février : 180 000 ; vendredi 5 février : 216 000 ; vendredi 16 juillet : 324 000 ; exemples A (612 000) et B (1 332 000) | Calcul en entiers avec `intdiv(... + 5000, 10000)`, plus de `float`|
| 7 | 18/12 15h50 | 2 | Séjour minimal : 5 nuits à Noël, 3 en haute saison, sinon 1 (R7) | `<3594980  >` | 24 → 27 décembre : 5 ; 14 → 16 juillet : 3 ; 20 → 23 décembre : 3 ; 22 → 28 décembre : 5 ; 23 → 24 décembre : 3 ; exemple H : 5 | La boucle ne s'arrête pas à la première nuit de haute saison : une nuit de Noël peut suivre |
| 8 | 18/12 16h10 | 2 | Branchement du séjour minimal dans `POST /devis` (R7) | `<aab9ef7>` | 24 → 27 décembre : refus (5 nuits) ; 14 → 16 juillet : refus (3 nuits) ; 20 → 23 décembre : accepté ; exemple H : accepté ; capacité refusée seule ; essais `curl` et navigateur | R7 n'est contrôlé que si R1, R3 et R4 sont respectées (énoncé 2.4) |
| 9 | 18/12 16h35 | 3 | Table de décision de l'annulation dans `NOTES.md` | `<e09b2ad>` | Limites de chaque palier relues à la main, hors haute saison et en haute saison | Seuils doublés en haute saison : 28, 14, 4 jours |
| 10 | 18/12 17h00 | 3 | Calcul de la pénalité, du remboursement et du reste dû (R13, R14) | `<ad03549>` | Exemples de l'énoncé (Rakoto 3 cas, haute saison 4 cas), 14 limites de paliers, arrondi 301,5 → 302 | Seule la nuit d'arrivée décide de la saison ; arrivée dépassée = 100 % |
| 11 | 18/12 17h30 | 3 | Route `POST /annuler/@id` : refus et suppression logique (R13, R14) | `<e579aab>` | Rakoto : 0 / 136800 / 319200 Ar ; haute saison : 0 / 1020600 / 1020600 / 1458000 Ar ; refus : inconnue, déjà annulée, jour du départ, après le départ, date invalide ; essais `curl` et navigateur | Annulation la veille du départ acceptée à 100 % ; le reste dû n'est pas stocké (pas de colonne) |
## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `b73c0d8` | La requête compte deux fois les fermetures qui touchent une réservation | `7d8e3f4` |
| 2 | `3b5a8f1` | Le pourcentage de fidélité est écrit en dur à deux endroits | `f6e07c3` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `2a6b9c0` |
| 2 | | |
| 3 | | |
