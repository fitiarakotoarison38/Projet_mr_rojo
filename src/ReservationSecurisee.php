<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use RuntimeException;
use Throwable;

/** Enregistre une réservation après avoir verrouillé et revérifié les disponibilités. */
final class ReservationSecurisee
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * Vérifie la disponibilité et insère la réservation dans la même transaction.
     * Les valeurs financières doivent provenir du devis recalculé côté serveur.
     *
     * @param array{id_bungalow:int, nom_client:string, email:string, arrivee:string,
     *     depart:string, adultes:int, enfants:int, net:int, taxe:int, verse:int, cree_le:string} $r
     */
    public function enregistrer(array $r): void
    {
        // SQLite prend le verrou d'écriture avant le contrôle de disponibilité.
        $this->db->exec('BEGIN IMMEDIATE');

        try {
            $disponibilite = new Disponibilite($this->db);
            if (!$disponibilite->estDisponible(
                $r['id_bungalow'],
                $r['arrivee'],
                $r['depart']
            )) {
                throw new RuntimeException('Le bungalow est indisponible pour ces dates.');
            }

            $requete = $this->db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                     statut, net, taxe, verse, cree_le)
                 VALUES
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                     'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
            );
            $requete->execute($r);

            $this->db->exec('COMMIT');
        } catch (Throwable $e) {
            // La transaction est explicitement fermée sur toute erreur.
            try {
                $this->db->exec('ROLLBACK');
            } catch (Throwable) {
                // BEGIN IMMEDIATE peut avoir échoué avant l'ouverture d'une transaction.
            }
            throw $e;
        }
    }
}
