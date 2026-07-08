<?php

require_once __DIR__ . '/../app/helpers.php';
$pdo = require __DIR__ . '/../app/db.php';

start_session();

$id = $_GET['id'] ?? '';

if (!$id || !is_numeric($id)) {
    die("Livre introuvable.");
}

$stmt = $pdo->prepare("
    SELECT *
    FROM livres
    WHERE id = ?
");

$stmt->execute([$id]);

$livre = $stmt->fetch();

if (!$livre) {
    die("Livre introuvable.");
}
?>

<!doctype html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Détails du livre</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

    <h1>Détails du livre</h1>

    <table>

        <tr>
            <th>Titre</th>
            <td><?= e($livre['titre']) ?></td>
        </tr>

        <tr>
            <th>Auteur</th>
            <td><?= e($livre['auteur']) ?></td>
        </tr>

        <tr>
            <th>Description</th>
            <td><?= e($livre['description']) ?></td>
        </tr>

        <tr>
            <th>Maison d'édition</th>
            <td><?= e($livre['maison_edition']) ?></td>
        </tr>

        <tr>
            <th>Nombre d'exemplaires</th>
            <td><?= e($livre['nombre_exemplaire']) ?></td>
        </tr>

    </table>

    <br>

    <form action="lecture.php" method="post">

        <input
            type="hidden"
            name="id"
            value="<?= e($livre['id']) ?>"
        >

        <button type="submit">
            Ajouter à ma liste de lecture
        </button>

    </form>

    <br>

    <a href="results.php">← Retour aux résultats</a>

</div>
<script src="assets/app.js"></script>
</body>
</html>

