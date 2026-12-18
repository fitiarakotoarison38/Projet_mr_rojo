<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Acompte;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\RemiseFidelite;
use Bungalows\RemiseLongueDuree;
use Bungalows\Remises;
use Bungalows\ReservationSecurisee;
use Bungalows\Saison;
use Bungalows\TaxeSejour;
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

/** Revalide les données et recalcule les montants côté serveur avant réservation. */
function preparerReservation(PDO $db, array $saisie, string $jour): array
{
    $erreurs = [];
    $arrivee = Dates::lire($saisie['arrivee']);
    $depart = Dates::lire($saisie['depart']);
    $dateDuJour = Dates::lire($jour);

    if ($arrivee === null || $depart === null || $dateDuJour === null) {
        return ['erreurs' => ['Les dates doivent être valides.']];
    }
    if ($arrivee < $dateDuJour) {
        $erreurs[] = 'L’arrivée ne peut pas être dans le passé.';
    }
    if ($depart <= $arrivee) {
        $erreurs[] = 'Le départ doit être après l’arrivée.';
        return ['erreurs' => $erreurs];
    }

    $nuits = Dates::nuits($saisie['arrivee'], $saisie['depart']);
    if (count($nuits) > 30) {
        $erreurs[] = 'Un séjour ne peut pas dépasser 30 nuits.';
    }
    if ($saisie['adultes'] < 1 || $saisie['enfants'] < 0) {
        $erreurs[] = 'Il faut au moins un adulte et un nombre d’enfants positif ou nul.';
    }
    if ($saisie['nom_client'] === '' || filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = 'Le nom et une adresse courriel valide sont requis.';
    }

    $q = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = :id');
    $q->execute(['id' => $saisie['id_bungalow']]);
    $bungalow = $q->fetch();
    if ($bungalow === false) {
        $erreurs[] = 'Le bungalow demandé n’existe pas.';
    } elseif ($saisie['adultes'] + intdiv($saisie['enfants'] + 1, 2) > (int) $bungalow['capacite']) {
        $erreurs[] = 'La capacité du bungalow est dépassée.';
    }

    $noel = false;
    $hauteSaison = false;
    foreach ($nuits as $nuit) {
        $md = substr($nuit, 5);
        $noel = $noel || ($md >= '12-24' || $md <= '01-01');
        $hauteSaison = $hauteSaison || Saison::coefficient($nuit) === 150;
    }
    $minimum = $noel ? 5 : ($hauteSaison ? 3 : 1);
    if (count($nuits) < $minimum) {
        $erreurs[] = "Ce séjour doit durer au moins $minimum nuit(s).";
    }
    if ($erreurs !== []) {
        return ['erreurs' => $erreurs];
    }

    $sousTotal = 0;
    $detail = [];
    foreach ($nuits as $nuit) {
        $weekEnd = in_array((int) Dates::lire($nuit)->format('N'), [5, 6], true) ? 120 : 100;
        $prix = intdiv((int) $bungalow['prix_base'] * Saison::coefficient($nuit) * $weekEnd + 5000, 10000);
        $sousTotal += $prix;
        $detail[] = [$nuit, $prix];
    }
    $longueDuree = RemiseLongueDuree::calculer(count($nuits), $sousTotal);
    $fidelite = (new RemiseFidelite($db))->pourcentage(
        $saisie['email'], $jour, $saisie['arrivee'], $saisie['depart']
    );
    if ($hauteSaison) {
        $fidelite = 0;
    }
    $remise = Remises::choisir($sousTotal, $longueDuree['pourcentage'], $fidelite);
    $net = $sousTotal - $remise['montant'];
    $taxe = TaxeSejour::calculer($saisie['adultes'], count($nuits));

    return [
        'erreurs' => [],
        'reservation' => $saisie + [
            'net' => $net,
            'taxe' => $taxe,
            'verse' => Acompte::calculer($net, $saisie['arrivee'], $jour),
            'cree_le' => $jour,
        ],
        'resultat' => [
            'erreurs' => [],
            'lignes' => [
                ['Nuits', count($nuits)], ['Sous-total', $sousTotal],
                ['Remise ' . $remise['type'] . ' (' . $remise['pourcentage'] . '%)', $remise['montant']],
                ['Net', $net], ['Taxe de séjour', $taxe], ['Acompte', Acompte::calculer($net, $saisie['arrivee'], $jour)],
            ],
            'detail' => $detail,
            'reservable' => true,
        ],
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());
Flight::route('POST /devis', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $erreurs = [];
    $arrivee = Dates::lire($saisie['arrivee']);
    $depart = Dates::lire($saisie['depart']);
    $dateDuJour = Dates::lire($jour);

    if ($arrivee === null || $depart === null) {
        $erreurs[] = 'Les dates d’arrivée et de départ doivent être valides.';
    } elseif ($dateDuJour === null) {
        $erreurs[] = 'La date du jour doit être valide.';
    } else {
        if ($arrivee < $dateDuJour) {
            $erreurs[] = 'L’arrivée ne peut pas être dans le passé.';
        }
        if ($depart <= $arrivee) {
            $erreurs[] = 'Le départ doit être après l’arrivée.';
        } elseif ($arrivee->diff($depart)->days > 30) {
            $erreurs[] = 'Un séjour ne peut pas dépasser 30 nuits.';
        }

        if ($saisie['adultes'] < 1) {
            $erreurs[] = 'Le séjour doit comprendre au moins un adulte.';
        }
        if ($saisie['enfants'] < 0) {
            $erreurs[] = 'Le nombre d’enfants ne peut pas être négatif.';
        }

        $db = Base::ouvrir();
        $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $saisie['id_bungalow']]);
        $capacite = $requete->fetchColumn();

        if ($capacite === false) {
            $erreurs[] = 'Le bungalow demandé n’existe pas.';
        } elseif ($saisie['enfants'] >= 0
            && $saisie['adultes'] + intdiv($saisie['enfants'] + 1, 2) > (int) $capacite
        ) {
            $erreurs[] = 'La capacité du bungalow est dépassée.';
        }

        if ($erreurs === [] && !(new Disponibilite($db))->estDisponible(
            $saisie['id_bungalow'],
            $saisie['arrivee'],
            $saisie['depart']
        )) {
            $erreurs[] = 'Le bungalow est indisponible pour ces dates.';
        }
    }

    $resultat = [
        'erreurs' => $erreurs,
        'lignes' => [],
        'detail' => [],
        'reservable' => false,
    ];
    $db = Base::ouvrir();
    if ($erreurs === []) {
        $preparation = preparerReservation($db, $saisie, $jour);
        if ($preparation['erreurs'] !== []) {
            $resultat['erreurs'] = $preparation['erreurs'];
        } else {
            $resultat = $preparation['resultat'];
        }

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
        'jour' => $jour,
        'resultat' => $resultat,
    ]);
});

Flight::route('POST /reserver', function (): void {
    $db = Base::ouvrir();
    $saisie = demande();
    $jour = jourDuFormulaire();
    $preparation = preparerReservation($db, $saisie, $jour);

    if ($preparation['erreurs'] !== []) {
        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => ['erreurs' => $preparation['erreurs'], 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    try {
        (new ReservationSecurisee($db))->enregistrer($preparation['reservation']);
        page(['saisie' => $saisie, 'jour' => $jour, 'message' => ['type' => 'ok', 'texte' => 'Réservation confirmée.']]);
    } catch (RuntimeException $e) {
        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'message' => ['type' => 'erreur', 'texte' => $e->getMessage()],
        ]);
    } catch (Throwable) {
        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'message' => ['type' => 'erreur', 'texte' => 'La réservation n’a pas pu être enregistrée.'],
        ]);
    }
});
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
