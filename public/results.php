<?php

require_once __DIR__ . '/../app/helpers.php';
$pdo = require __DIR__ . '/../app/db.php';

start_session();

$recherche = trim($_POST['recherche'] ?? '');

$rows = [];

if ($recherche !== '') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM livres
        WHERE titre LIKE :recherche
           OR auteur LIKE :recherche
        ORDER BY titre
    ");

    $stmt->execute([
        ':recherche' => "%$recherche%"
    ]);

    $rows = $stmt->fetchAll();
}
?>

<!doctype html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Résultats de recherche</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

    <h1>Résultats de la recherche</h1>

    <p>
        Recherche : <strong><?= e($recherche) ?></strong>
    </p>

    <?php if ($rows): ?>

        <table>

            <thead>

                <tr>

                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach ($rows as $livre): ?>

                <tr>

                    <td><?= e($livre['titre']) ?></td>

                    <td><?= e($livre['auteur']) ?></td>

                    <td>

                        <a href="details.php?id=<?= e($livre['id']) ?>">
                            Voir les détails
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    <?php else: ?>

        <p>Aucun livre trouvé.</p>

    <?php endif; ?>

    <br>

    <a href="index.php">← Retour à l'accueil</a>

</div>
<script src="assets/app.js"></script>
</body>
</html>

