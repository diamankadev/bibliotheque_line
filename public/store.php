<?php

require_once __DIR__ . '/../app/auth.php';

require_login();

$pdo = require __DIR__ . '/../app/db.php';

start_session();

$titre = trim($_POST['titre'] ?? '');
$auteur = trim($_POST['auteur'] ?? '');
$description = trim($_POST['description'] ?? '');
$maison_edition = trim($_POST['maison_edition'] ?? '');
$nombre_exemplaire = trim($_POST['nombre_exemplaire'] ?? '');

if (
    $titre === '' ||
    $auteur === '' ||
    $description === '' ||
    $maison_edition === '' ||
    $nombre_exemplaire === ''
) {
    set_flash('error', 'Tous les champs sont obligatoires.');
    header('Location: create.php');
    exit;
}

$sql = "INSERT INTO livres (
            titre,
            auteur,
            description,
            maison_edition,
            nombre_exemplaire
        ) VALUES (
            :titre,
            :auteur,
            :description,
            :maison_edition,
            :nombre_exemplaire
        )";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':titre' => $titre,
    ':auteur' => $auteur,
    ':description' => $description,
    ':maison_edition' => $maison_edition,
    ':nombre_exemplaire' => $nombre_exemplaire
]);

set_flash('success', 'Le livre a été ajouté avec succès.');

header('Location: index.php');
exit;

