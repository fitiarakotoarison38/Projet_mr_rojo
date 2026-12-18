<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class Acompte
{
    private const SEUIL_JOURS = 7;
    private const PAS_ARRONDI = 1000;

    public static function calculer(int $net, string $arrivee, string $jour): int
    {
        if ($net < 0) {
            throw new InvalidArgumentException('Le net doit être positif ou nul.');
        }
        if (Dates::lire($arrivee) === null || Dates::lire($jour) === null) {
            throw new InvalidArgumentException('Les dates d’arrivée et du jour doivent être valides.');
        }
        if (Dates::ecartJours($jour, $arrivee) < self::SEUIL_JOURS) {
            return $net;
        }

        $acompteArrondi = intdiv(3 * $net + 9999, 10000) * self::PAS_ARRONDI;

        return min($acompteArrondi, $net);
    }
}
