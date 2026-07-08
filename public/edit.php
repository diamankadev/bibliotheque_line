<?php

require_once __DIR__ . '/../app/auth.php';

require_login();

$pdo = require __DIR__ . '/../app/db.php';

start_session();


$id = $_GET['id'] ?? '';


if (!$id || !is_numeric($id)) {

    header('Location: index.php');

    exit;
}


$stmt = $pdo->prepare("
    SELECT *
    FROM livres
    WHERE id = :id
");


$stmt->execute([
    ':id' => $id
]);


$livre = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$livre) {

    set_flash(
        'error',
        'Livre introuvable.'
    );

    header('Location: index.php');

    exit;
}

?>


<!doctype html>
<html lang="fr">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Modifier un livre</title>

    <link rel="stylesheet" href="assets/style.css">

</head>


<body>


<div class="container">


    <h1>
        Modifier un livre
    </h1>


    <form action="update.php" method="post">


        <input
            type="hidden"
            name="id"
            value="<?= e($livre['id']) ?>"
        >


        <p>

            <label for="titre">
                Titre
            </label>


            <input
                type="text"
                id="titre"
                name="titre"
                value="<?= e($livre['titre']) ?>"
                required
            >

        </p>


        <p>

            <label for="auteur">
                Auteur
            </label>


            <input
                type="text"
                id="auteur"
                name="auteur"
                value="<?= e($livre['auteur']) ?>"
                required
            >

        </p>


        <p>

            <label for="description">
                Description
            </label>


            <textarea
                id="description"
                name="description"
                rows="5"
                required
            ><?= e($livre['description']) ?></textarea>

        </p>


        <p>

            <label for="maison_edition">
                Maison d'édition
            </label>


            <input
                type="text"
                id="maison_edition"
                name="maison_edition"
                value="<?= e($livre['maison_edition']) ?>"
                required
            >

        </p>


        <p>

            <label for="nombre_exemplaire">
                Nombre d'exemplaires
            </label>


            <input
                type="number"
                id="nombre_exemplaire"
                name="nombre_exemplaire"
                value="<?= e($livre['nombre_exemplaire']) ?>"
                min="0"
                required
            >

        </p>


        <button type="submit">

            Enregistrer les modifications

        </button>


        <a href="index.php">

            Annuler

        </a>


    </form>


</div>

<script src="assets/app.js"></script>

</body>
</html>
