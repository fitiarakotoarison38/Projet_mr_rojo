<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public function __construct(private PDO $db)
    {
    }

    public function estDisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $reservationAIgnorer = null
    ): bool {
        $sql = <<<'SQL'
            SELECT COUNT(*) FROM (
                SELECT id
                FROM reservation
                WHERE id_bungalow = :res_bungalow
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :res_depart
                  AND depart > :res_arrivee
                  AND (:ignorer_res_null IS NULL OR id <> :ignorer_res_id)

                UNION ALL

                SELECT id
                FROM fermeture
                WHERE id_bungalow = :fer_bungalow
                  AND debut < :fer_depart
                  AND fin > :fer_arrivee
            )
            SQL;

        $requete = $this->db->prepare($sql);
        $requete->execute([
            'res_bungalow' => $idBungalow,
            'res_depart' => $depart,
            'res_arrivee' => $arrivee,
            'ignorer_res_null' => $reservationAIgnorer,
            'ignorer_res_id' => $reservationAIgnorer,
            'fer_bungalow' => $idBungalow,
            'fer_depart' => $depart,
            'fer_arrivee' => $arrivee,
        ]);

        return (int) $requete->fetchColumn() === 0;
    }
}