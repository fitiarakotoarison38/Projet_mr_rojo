<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class Remises
{
    /**
     * @return array{type: string, pourcentage: int, montant: int}
     */
    public static function choisir(
        int $sousTotal,
        int $pourcentageLongueDuree,
        int $pourcentageFidelite
    ): array {
        self::verifierPourcentage($pourcentageLongueDuree);
        self::verifierPourcentage($pourcentageFidelite);

        if ($pourcentageLongueDuree > 0 && $pourcentageLongueDuree >= $pourcentageFidelite) {
            $type = 'longue durée';
            $pourcentage = $pourcentageLongueDuree;
        } elseif ($pourcentageFidelite > 0) {
            $type = 'fidélité';
            $pourcentage = $pourcentageFidelite;
        } else {
            $type = 'aucune';
            $pourcentage = 0;
        }

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => self::montant($sousTotal, $pourcentage),
        ];
    }

    public static function montant(int $sousTotal, int $pourcentage): int
    {
        if ($sousTotal < 0) {
            throw new InvalidArgumentException('Le sous-total doit être positif ou nul.');
        }
        self::verifierPourcentage($pourcentage);

        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    private static function verifierPourcentage(int $pourcentage): void
    {
        if ($pourcentage < 0 || $pourcentage > 100) {
            throw new InvalidArgumentException('Le pourcentage doit être compris entre 0 et 100.');
        }
    }
}
