<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;

final class RemiseFidelite
{
    public function __construct(private PDO $db)
    {
    }

    public function pourcentage(string $email, string $jour, string $arrivee, string $depart): int
    {
        $emailNormalise = strtoupper(trim($email));
        if ($emailNormalise === '') {
            throw new InvalidArgumentException('Le courriel du client est requis.');
        }
        if (Dates::lire($jour) === null) {
            throw new InvalidArgumentException('La date du jour doit être valide.');
        }
        if (Saison::sejourEnHauteSaison($arrivee, $depart)) {
            return 0;
        }

        $requete = $this->db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND depart <= :jour
               AND UPPER(TRIM(email)) = :email"
        );
        $requete->execute([
            'jour' => $jour,
            'email' => $emailNormalise,
        ]);
        $sejoursTermines = (int) $requete->fetchColumn();

        return $sejoursTermines >= 5 ? 8 : ($sejoursTermines >= 2 ? 5 : 0);
    }
}
