<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
Flight::route('POST /devis', function () {
    $saisie = demande();
    $jour = jourDuFormulaire();

    // Capacité du bungalow demandé (un numéro inexistant est refusé)
    $st = Base::ouvrir()->prepare('SELECT capacite FROM bungalow WHERE id = ?');
    $st->execute([$saisie['id_bungalow']]);
    $capacite = $st->fetchColumn();

    if ($capacite === false) {
        $erreurs = ["Ce bungalow n'existe pas."];
    } else {
        $erreurs = Validation::verifier(
            $saisie['arrivee'],
            $saisie['depart'],
            $saisie['adultes'],
            $saisie['enfants'],
            (int) $capacite,
            $jour
        );
        if ($erreurs === []) {
            $erreurs = Validation::sejourMinimal($saisie['arrivee'], $saisie['depart']);
        }
        // La Personne B ajoutera ici le contrôle de disponibilité (R2).
    }

    page([
        'saisie' => $saisie,
        'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => $erreurs === []],
        'message' => $erreurs === [] ? ['type' => 'ok', 'texte' => 'Demande acceptable.'] : null,
    ]);
});
Flight::route('POST /annuler/@id', function ($id) {
    $res = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());

    if ($res['erreurs'] !== []) {
        page(['message' => ['type' => 'erreur', 'texte' => implode(' ', $res['erreurs'])]]);
        return;
    }

    $c = $res['calcul'];
    page(['message' => ['type' => 'ok', 'texte' => sprintf(
        'Réservation n° %d annulée. Pénalité : %d Ar (%d %%), remboursement : %d Ar, reste dû : %d Ar.',
        (int) $id, $c['penalite'], $c['pourcentage'], $c['remboursement'], $c['reste_du']
    )]]);
});

//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
