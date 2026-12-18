<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Annulation d'une réservation : pénalité, remboursement, reste dû (R13, R14).
 * La date d'annulation est un paramètre (jamais date() dans une règle). Montants en entiers.
 */
final class Annulation
{
    /**
     * Pourcentage de pénalité (0, 30, 70 ou 100) selon les jours avant l'arrivée.
     * R14 : si la nuit d'arrivée est de haute saison, les seuils de jours sont doublés.
     * Seule la nuit d'arrivée compte, pas le reste du séjour.
     */
    public static function pourcentage(string $dateAnnulation, string $arrivee): int
    {
        $jours = Dates::ecartJours($dateAnnulation, $arrivee); // négatif si l'arrivée est dépassée
        $facteur = Tarif::saison($arrivee) === 150 ? 2 : 1;

        if ($jours >= 14 * $facteur) {
            return 0;
        }
        if ($jours >= 7 * $facteur) {
            return 30;
        }
        if ($jours >= 2 * $facteur) {
            return 70;
        }
        return 100;
    }

    /**
     * R13 : pénalité (arrondie à l'entier le plus proche, 0,5 vers le haut), remboursement et reste dû.
     */
    public static function calculer(int $net, int $verse, string $dateAnnulation, string $arrivee): array
    {
        $pourcentage = self::pourcentage($dateAnnulation, $arrivee);
        $penalite = intdiv($net * $pourcentage + 50, 100);

        return [
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
        /**
     * Annule une réservation (suppression logique : la ligne reste, son statut devient ANNULEE).
     * Retourne ['erreurs' => [textes]] en cas de refus, sinon ['erreurs' => [], 'calcul' => [...], 'reservation' => [...]].
     * La date d'annulation est un paramètre.
     */
    public static function annuler(\PDO $db, int $id, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ['erreurs' => ["La date d'annulation (date du jour de simulation) n'est pas valide."]];
        }

        $st = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $st->execute([$id]);
        $reservation = $st->fetch(\PDO::FETCH_ASSOC);

        if ($reservation === false) {
            return ['erreurs' => ['Réservation inconnue.']];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['erreurs' => ['Cette réservation est déjà annulée.']];
        }
        if ($dateAnnulation >= $reservation['depart']) {
            return ['erreurs' => ["Séjour terminé : l'annulation doit avoir lieu avant la date de départ."]];
        }

        $calcul = self::calculer((int) $reservation['net'], (int) $reservation['verse'], $dateAnnulation, $reservation['arrivee']);

        // Le « AND statut = CONFIRMEE » empêche une double annulation simultanée.
        $maj = $db->prepare(
            "UPDATE reservation SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ?
             WHERE id = ? AND statut = 'CONFIRMEE'"
        );
        $maj->execute([$calcul['penalite'], $calcul['remboursement'], $dateAnnulation, $id]);

        if ($maj->rowCount() !== 1) {
            return ['erreurs' => ['Cette réservation est déjà annulée.']];
        }
        return ['erreurs' => [], 'calcul' => $calcul, 'reservation' => $reservation];
    }
}