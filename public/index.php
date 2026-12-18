<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

function dateValide(string $texte): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

function controleR1(PDO $pdo, string $client, string $couverts, string $menu): ?string
{
    if ($client === '' || mb_strlen($client) > 40) {
        return 'R1 : le nom du client doit contenir entre 1 et 40 caractères.';
    }
    if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
        return 'R1 : le nombre de couverts doit être un entier entre 1 et 50.';
    }
    $requete = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
    $requete->execute([$menu]);
    if ((int) $requete->fetchColumn() === 0) {
        return 'R1 : ce menu n\'existe pas.';
    }
    return null;
}

function controleR2(string $debut, string $fin): ?string
{
    if (!dateValide($debut) || !dateValide($fin)) {
        return 'R2 : les dates doivent être réelles, au format AAAA-MM-JJ.';
    }
    if ($fin < $debut) { 
        return 'R2 : la date de fin ne peut pas être avant la date de début.';
    }
    $jours = (new DateTime($debut))->diff(new DateTime($fin))->days + 1;
    if ($jours > 5) {
        return 'R2 : une réservation dure 5 jours au maximum.';
    }
    return null;
}

function controleR3(string $dateJour, string $debut): ?string
{
    $ecart = (int) (new DateTime($dateJour))->diff(new DateTime($debut))->format('%r%a');
    if ($ecart < 2) {
        return 'R3 : la réservation doit commencer au moins 2 jours après la date du jour.';
    }
    return null;
}

function controleR4(PDO $pdo, string $debut, string $fin, int $couverts): ?string
{
    $requete = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0) FROM reservations
         WHERE statut = 'confirmee' AND date_debut <= ? AND date_fin >= ?"
    );
    $jour = new DateTime($debut);
    $dernier = new DateTime($fin);
    while ($jour <= $dernier) {                 
        $texte = $jour->format('Y-m-d');
        $requete->execute([$texte, $texte]);
        $dejaReserves = (int) $requete->fetchColumn();
        if ($dejaReserves + $couverts > 120) {
            return 'R4 : plus assez de places le ' . $texte . ' (' . $dejaReserves . ' déjà réservés sur 120).';
        }
        $jour->modify('+1 day');
    }
    return null;
}


Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $post = Flight::request()->data->getData();

    $client    = trim((string) ($post['client'] ?? ''));
    $menu      = trim((string) ($post['menu'] ?? ''));
    $couverts  = trim((string) ($post['couverts'] ?? ''));
    $dateDebut = trim((string) ($post['date_debut'] ?? ''));
    $dateFin   = trim((string) ($post['date_fin'] ?? ''));
    $dateJour  = trim((string) ($post['date_jour'] ?? ''));
    if (!dateValide($dateJour)) {
        $dateJour = '2026-03-02'; 
    }

    $erreur = controleR1($pdo, $client, $couverts, $menu);
    if ($erreur === null) {
        $erreur = controleR2($dateDebut, $dateFin);
    }
    
    if ($erreur === null){
        $erreur = controleR3($dateJour,$dateDebut);
    }

    if ($erreur === null){
        $erreur = controleR4($pdo,$dateDebut,$dateFin,(int) $couverts);
    }

    if ($erreur === null) {
        $requete = $pdo->prepare(
            "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?)"
        );
        $requete->execute([$client, $menu, (int) $couverts, $dateDebut, $dateFin, $dateJour]);
        $message = 'Réservation enregistrée pour ' . $client . '.';
        $saisie = [];
    } else {
        $message = $erreur;
        $saisie = $post; 
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $erreur === null ? 'succes' : 'erreur',
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
});
Flight::start();
