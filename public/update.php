<?php

require_once __DIR__ . '/../app/auth.php';

require_login();

$pdo = require __DIR__ . '/../app/db.php';

start_session();

$id = $_POST['id'] ?? '';

$titre = trim($_POST['titre'] ?? '');
$auteur = trim($_POST['auteur'] ?? '');
$description = trim($_POST['description'] ?? '');
$maison_edition = trim($_POST['maison_edition'] ?? '');
$nombre_exemplaire = trim($_POST['nombre_exemplaire'] ?? '');

if (
    !$id ||
    $titre === '' ||
    $auteur === '' ||
    $description === '' ||
    $maison_edition === '' ||
    $nombre_exemplaire === ''
) {
    set_flash('error', 'Tous les champs sont obligatoires.');
    header('Location: edit.php?id=' . $id);
    exit;
}

$sql = "UPDATE livres
        SET
            titre = :titre,
            auteur = :auteur,
            description = :description,
            maison_edition = :maison_edition,
            nombre_exemplaire = :nombre_exemplaire
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':titre' => $titre,
    ':auteur' => $auteur,
    ':description' => $description,
    ':maison_edition' => $maison_edition,
    ':nombre_exemplaire' => $nombre_exemplaire,
    ':id' => $id
]);

set_flash('success', 'Le livre a été modifié avec succès.');

header('Location: index.php');
exit;
