<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Contrôles de la demande de séjour (règles R1, R3, R4).
 * Chaque méthode retourne une liste de textes de refus (liste vide = rien à refuser).
 */
final class Validation
{
    /**
     * R1 : les dates sont de vraies dates AAAA-MM-JJ, l'arrivée n'est pas dans le passé,
     * le départ est strictement après l'arrivée.
     * La date du jour est un paramètre (jamais de date() ici).
     */
    public static function dates(string $arrivee, string $depart, string $aujourdhui): array
    {
        $erreurs = [];

        // 1) Dates invalides : seul ce refus doit s'afficher (énoncé 2.4)
        if (Dates::lire($arrivee) === null) {
            $erreurs[] = "La date d'arrivée n'est pas une date valide (format AAAA-MM-JJ).";
        }
        if (Dates::lire($depart) === null) {
            $erreurs[] = "La date de départ n'est pas une date valide (format AAAA-MM-JJ).";
        }
        if ($erreurs !== []) {
            return $erreurs;
        }

        // 2) Les dates sont valides : on peut les comparer comme des textes
        if ($arrivee < $aujourdhui) {
            $erreurs[] = "L'arrivée ne peut pas être dans le passé.";
        }
        if ($depart <= $arrivee) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }
        return $erreurs;
    }
    /**
     * R4 : le séjour dure 30 nuits au plus, et il y a au moins un adulte.
     * À appeler seulement si les dates sont valides (R1 déjà contrôlée).
     * Les deux refus peuvent s'afficher ensemble.
    */
    public static function dureeEtAdultes(string $arrivee, string $depart, int $adultes): array
    {
        $erreurs = [];

        // Nombre de nuits = écart en jours entre l'arrivée et le départ
        if (Dates::ecartJours($arrivee, $depart) > 30) {
            $erreurs[] = "Un séjour dure 30 nuits au plus.";
        }
        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }
        return $erreurs;
    }
    /**
     * R3 : adultes + ⌈enfants / 2⌉ ne dépasse pas la capacité du bungalow.
     * Deux enfants occupent une place ; un enfant seul en occupe une aussi (arrondi supérieur).
     * Calcul en entiers : intdiv($enfants + 1, 2) est l'arrondi supérieur de $enfants / 2.
     */
    public static function capacite(int $adultes, int $enfants, int $capaciteBungalow): array
    {
        $places = $adultes + intdiv($enfants + 1, 2);

        if ($places > $capaciteBungalow) {
            return ["Capacité dépassée : $places places nécessaires pour un bungalow de $capaciteBungalow places."];
        }
        return [];
    }
    /**
     * Enchaîne les contrôles de la demande (R1, R4, R3) et retourne la liste des refus.
     * - date du jour de simulation invalide : seul ce refus ;
     * - date invalide ou incohérente (R1) : seuls les refus de dates, on s'arrête là ;
     * - sinon : refus de durée, d'adulte et de capacité, cumulables (énoncé 2.4).
    */
    public static function verifier(
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        int $capaciteBungalow,
        string $aujourdhui
    ): array {
        if (Dates::lire($aujourdhui) === null) {
            return ["La date du jour (simulation) n'est pas une date valide."];
        }

        $erreurs = self::dates($arrivee, $depart, $aujourdhui);
        if ($erreurs !== []) {
            return $erreurs;
        }

        return array_merge(
            self::dureeEtAdultes($arrivee, $depart, $adultes),
            self::capacite($adultes, $enfants, $capaciteBungalow)
        );
    }
  
    public static function sejourMinimal(string $arrivee, string $depart): array
    {
        $exige = Tarif::sejourMinimal($arrivee, $depart);
        $nuits = Dates::ecartJours($arrivee, $depart);

        if ($nuits < $exige) {
            return ["Séjour minimal : $exige nuits exigées ($nuits demandées)."];
        }
        return [];
    }
}