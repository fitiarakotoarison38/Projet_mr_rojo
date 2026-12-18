<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class Saison
{
    public static function coefficient(string $nuit): int
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new InvalidArgumentException('La date de la nuit doit être valide.');
        }

        $jourAnnee = $date->format('m-d');
        if (($jourAnnee >= '07-15' && $jourAnnee <= '09-15')
            || $jourAnnee >= '12-15'
            || $jourAnnee <= '01-05'
        ) {
            return 150;
        }
        if (($jourAnnee >= '05-01' && $jourAnnee <= '07-14')
            || ($jourAnnee >= '09-16' && $jourAnnee <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    public static function sejourEnHauteSaison(string $arrivee, string $depart): bool
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        if ($dateArrivee === null || $dateDepart === null || $dateDepart <= $dateArrivee) {
            throw new InvalidArgumentException('Les dates du séjour doivent former une période valide.');
        }

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::coefficient($nuit) === 150) {
                return true;
            }
        }

        return false;
    }
}
