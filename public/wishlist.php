<?php

require_once __DIR__ . '/../app/helpers.php';

start_session();

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if (isset($_GET['remove'])) {

    $id = (int) $_GET['remove'];

    foreach ($_SESSION['wishlist'] as $key => $livre) {

        if ($livre['id'] == $id) {

            unset($_SESSION['wishlist'][$key]);

            break;
        }
    }

    $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);

    header('Location: wishlist.php');
    exit;
}

$wishlist = $_SESSION['wishlist'];
?>

<!doctype html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Ma liste de lecture</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

    <h1>Ma liste de lecture</h1>

    <?php if ($wishlist): ?>

        <table>

            <thead>

                <tr>

                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach ($wishlist as $livre): ?>

                <tr>

                    <td><?= e($livre['titre']) ?></td>

                    <td><?= e($livre['auteur']) ?></td>

                    <td>

                        <a href="wishlist.php?remove=<?= e($livre['id']) ?>">
                            Retirer
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    <?php else: ?>

        <p>Votre liste de lecture est vide.</p>

    <?php endif; ?>

    <br>

    <a href="index.php">
        Retour à l'accueil
    </a>

</div>
<script src="assets/app.js"></script>
</body>
</html>
