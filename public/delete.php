<?php

require_once __DIR__ . '/../app/auth.php';

require_login();

$pdo = require __DIR__ . '/../app/db.php';

start_session();

$id = $_GET['id'] ?? '';

if (!$id || !is_numeric($id)) {
    set_flash('error', 'Livre introuvable.');
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM livres WHERE id = :id");
$stmt->execute([
    ':id' => $id
]);

$livre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livre) {
    set_flash('error', 'Livre introuvable.');
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM livres WHERE id = :id");
$stmt->execute([
    ':id' => $id
]);

set_flash('success', 'Le livre a été supprimé avec succès.');

header('Location: index.php');
exit;

