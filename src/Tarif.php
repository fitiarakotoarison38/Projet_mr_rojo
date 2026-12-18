<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Tarification : saison, prix d'une nuit, séjour minimal (R5, R6, R7).
 * Les montants sont des entiers, en ariary. La date du jour n'intervient jamais ici.
 */
final class Tarif
{
    /**
     * R5 : coefficient de saison de la nuit, en pourcentage (100, 120 ou 150). Bornes incluses.
     * - haute (150) : 15 juillet au 15 septembre, et 15 décembre au 5 janvier ;
     * - moyenne (120) : 1er mai au 14 juillet, et 16 septembre au 30 novembre ;
     * - basse (100) : le reste.
     * On compare « MM-JJ » : le format AAAA-MM-JJ rend la comparaison de textes correcte.
     */
    public static function saison(string $nuit): int
    {
        $md = substr($nuit, 5); // « MM-JJ »

        // Haute saison de fin d'année : « ou », car elle traverse le 1er janvier
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        return 100;
    }
}