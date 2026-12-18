<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\Saisie;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Affiche la page d'accueil, avec un message (ou sans message).
// Chaque route l'utilise : on n'écrit le Flight::render qu'une seule fois.
function afficherAccueil(?string $message, string $type, array $saisie, string $dateJour): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        // SELECT = lire des lignes dans une table
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,     // texte affiché en haut de page
        'type' => $type,           // 'succes' ou 'erreur'
        'saisie' => $saisie,       // valeurs à remettre dans le formulaire
        'dateJour' => $dateJour,
    ]);
}

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    afficherAccueil(null, 'succes', [], '2026-03-02');
});

// Le bouton « Réserver » envoie le formulaire ici.
Flight::route('POST /reserver', function () {
    // 1. Lire les champs du formulaire (texte vide si un champ manque)
    $donnees = Flight::request()->data->getData();
    $client = $donnees['client'] ?? '';
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '';

    // Ce qu'on remet dans le formulaire si la demande est refusée
    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couverts,
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin,
    ];

    $pdo = Database::connexion();

    // 2. Contrôles, dans l'ordre : R1, R2, R3, R4. Le premier refus s'affiche seul.
    $erreur = null;

    if (!Saisie::dateValide($dateJour)) {
        $erreur = 'Date du jour invalide : écrivez AAAA-MM-JJ.';
    }
    if ($erreur === null) {
        $erreur = Saisie::r1($pdo, $client, $menu, $couverts);
    }
    if ($erreur === null) {
        $erreur = Saisie::r2($dateDebut, $dateFin);
    }
    if ($erreur === null) {
        $erreur = Disponibilite::r3($dateJour, $dateDebut);
    }
    if ($erreur === null) {
        // Ici R1 est passée : $couverts est bien un entier.
        $erreur = Disponibilite::r4($pdo, $dateDebut, $dateFin, (int) trim($couverts));
    }

    // Un refus n'enregistre rien : on réaffiche la page avec l'erreur.
    if ($erreur !== null) {
        afficherAccueil($erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    // 3. Enregistrer la réservation (montant = 0 pour l'instant)
    // INSERT = ajouter une ligne. Les :noms sont remplacés par execute().
    $stmt = $pdo->prepare(
        'INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, :statut, :date_reservation)'
    );
    $stmt->execute([
        ':client' => trim($client),
        ':menu' => $menu,
        ':couverts' => (int) trim($couverts),
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':montant' => 0,
        ':statut' => 'confirmee',
        ':date_reservation' => $dateJour,   // la date du jour vient du formulaire
    ]);

    // 4. Réafficher la page avec un message de succès
    $numero = $pdo->lastInsertId();
    afficherAccueil(
        "Réservation n° $numero enregistrée. Montant : 0 Ar (le prix arrive au niveau 2).",
        'succes',
        [],
        $dateJour
    );
});

Flight::start();