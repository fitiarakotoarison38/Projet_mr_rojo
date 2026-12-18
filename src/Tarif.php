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
    
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $jourSemaine = (int) Dates::lire($nuit)->format('N'); // 1 = lundi ... 5 = vendredi, 6 = samedi
        $weekEnd = ($jourSemaine === 5 || $jourSemaine === 6) ? 120 : 100;

        return intdiv($prixBase * self::saison($nuit) * $weekEnd + 5000, 10000);
    }

    /** Prix de chaque nuit du séjour : liste de paires [nuit, prix] (format attendu par la page). */
    public static function prixDesNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    /** Vrai si au moins une nuit du séjour est de haute saison (utile pour R7 et pour R9 de la Personne B). */
    public static function contientHauteSaison(string $arrivee, string $depart): bool
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::saison($nuit) === 150) {
                return true;
            }
        }
        return false;
    }
    /**
     * R7 : nombre minimal de nuits exigé pour ce séjour.
    */
    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = 1;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $md = substr($nuit, 5); // « MM-JJ »
            // Période de fin d'année qui traverse le 1er janvier : « ou », comme pour R5
            if ($md >= '12-24' || $md <= '01-01') {
                return 5; // l'exigence la plus forte : inutile de continuer
            }
            if (self::saison($nuit) === 150) {
                $minimum = 3; // on continue : une nuit de Noël peut suivre
            }
        }
        return $minimum;
    }
}