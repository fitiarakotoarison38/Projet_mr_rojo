<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class RemiseLongueDuree
{
    /**
     * @return array{pourcentage: int, montant: int}
     */
    public static function calculer(int $nuits, int $sousTotal): array
    {
        if ($nuits < 0 || $sousTotal < 0) {
            throw new InvalidArgumentException('Le nombre de nuits et le sous-total doivent être positifs ou nuls.');
        }

        $pourcentage = $nuits >= 14 ? 15 : ($nuits >= 7 ? 10 : 0);

        return [
            'pourcentage' => $pourcentage,
            'montant' => intdiv($sousTotal * $pourcentage + 50, 100),
        ];
    }
}
