<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class TaxeSejour
{
    private const MONTANT_PAR_ADULTE_PAR_NUIT = 2000;
    private const NUITS_MAX_TAXABLES = 7;

    public static function calculer(int $adultes, int $nuits): int
    {
        if ($adultes < 0 || $nuits < 0) {
            throw new InvalidArgumentException('Le nombre d’adultes et de nuits doit être positif ou nul.');
        }

        return $adultes
            * min($nuits, self::NUITS_MAX_TAXABLES)
            * self::MONTANT_PAR_ADULTE_PAR_NUIT;
    }
}
