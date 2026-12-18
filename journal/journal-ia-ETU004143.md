# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** RAZAFINDRAKOTO Aristide
**Numéro étudiant :** ETU004143
**Binôme avec :** RAKOTOARISON Mino Fitia Sylvanoh (ETU004059)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 13h30 | Claude | Écrire la validation des dates de R1 | Gardée | (indiquez ici ce que vous avez changé, sinon « aucune ») | 6 essais en ligne de commande avec `php -r`, tous conformes | `d137c3b` |
| 2 | 13h55 | Claude | Écrire le contrôle de durée (30 nuits) et d'adulte (R4) | Gardée | (vos modifications, sinon « aucune ») | 5 essais avec `php -r`, dont la limite exacte de 30 nuits | `<d752174>` |
| 3 | 14h10 | Claude (Anthropic) | Écrire le contrôle de capacité de R3 avec arrondi supérieur en entiers | Gardée | (vos modifications, sinon « aucune ») | 6 essais avec `php -r`, dont les cas de l'énoncé (2/1, 2/4, 2/5) | `<0a5daa5>` |
| 4 | 14h25 | Claude | Écrire la route `POST /devis` et la méthode `Validation::verifier` | Gardée | (vos modifications, sinon « aucune ») | 9 essais avec `curl` + essai dans le navigateur | `<dd47e59>` |
| 5 | 14h55 | Claude (Anthropic) | Plan du niveau 2 et code de la saison d'une nuit (R5) | Gardée | (vos modifications, sinon « aucune ») | 15 dates aux bornes avec `php -r`, toutes OK | `<eb9ddb3>` |
| 6 | 15h15 | Claude | Écrire le prix d'une nuit (week-end, saison, arrondi entier) et le prix des nuits d'un séjour | Gardée | (vos modifications, sinon « aucune ») | 11 essais avec `php -r`, dont les cas d'arrondi et les sous-totaux de l'énoncé | `<184667b >` |
| 7 | 15h30 | Claude| Écrire le séjour minimal de R7 (Noël 5 nuits, haute saison 3 nuits, sinon 1) | Gardée | (vos modifications, sinon « aucune ») | 13 essais avec `php -r`, dont les trois cas de l'énoncé et le cas 22 → 28 décembre | `<3594980>` |
| 8 | 15h45 | Claude (Anthropic) | Brancher le contrôle du séjour minimal dans la route `POST /devis` | Gardée | (vos modifications, sinon « aucune ») | 7 essais `curl` + essai dans le navigateur, et rejeu des essais du niveau 1 | `<aab9ef7>` |
| 9 | 16h20 | Claude (Anthropic) | Table de décision de l'annulation (R13, R14) | Gardée | (vos modifications, sinon « aucune ») | Comparée à l'énoncé ligne par ligne | `<e09b2ad>` |
| 10 | 16h30 | Claude (Anthropic) | Écrire le calcul de la pénalité, du remboursement et du reste dû | Gardée | (vos modifications, sinon « aucune ») | 25 essais avec `php -r`, dont les exemples de l'énoncé et les limites de paliers | `<ad03549>` |
| 11 | 17h00 | Claude (Anthropic) | Écrire l'annulation en suppression logique et la route `POST /annuler/@id` | Gardée | (vos modifications, sinon « aucune ») | Essais `curl` sur les 7 cas de l'énoncé et les refus, essai dans le navigateur | `<e579aab>` |
## Bilan personnel

1. L'IA a proposé `<=` pour le chevauchement. Je l'ai repéré avec le tableau fait à la main avant de coder : le cas « 10 → 14 et 14 → 16 » devait donner « pas de chevauchement ».
2. J'ai compris pourquoi la comparaison de textes `AAAA-MM-JJ` fonctionne pour les dates.
3. R14 : seule la nuit d'arrivée décide de la saison de l'annulation, pas le reste du séjour.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
