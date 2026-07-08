<?php

require_once __DIR__ . '/../app/auth.php';

require_login();

start_session();

?>

<!doctype html>

<html lang="fr">

<head>

    <meta charset="utf-8">

    <title>Ajouter un livre</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

    <h1>Ajouter un livre</h1>

    <form action="store.php" method="post">

        <p>

            <label for="titre">
                Titre
            </label>

            <br>

            <input
                type="text"
                id="titre"
                name="titre"
                required
            >

        </p>

        <p>

            <label for="auteur">
                Auteur
            </label>

            <br>

            <input
                type="text"
                id="auteur"
                name="auteur"
                required
            >

        </p>

        <p>

            <label for="description">
                Description
            </label>

            <br>

            <textarea
                id="description"
                name="description"
                rows="5"
                required
            ></textarea>

        </p>

        <p>

            <label for="maison_edition">
                Maison d'édition
            </label>

            <br>

            <input
                type="text"
                id="maison_edition"
                name="maison_edition"
                required
            >

        </p>

        <p>

            <label for="nombre_exemplaire">
                Nombre d'exemplaires
            </label>

            <br>

            <input
                type="number"
                id="nombre_exemplaire"
                name="nombre_exemplaire"
                min="0"
                required
            >

        </p>

        <button type="submit">

            Enregistrer

        </button>

        <a href="index.php">

            Annuler

        </a>

    </form>

</div>
<script src="assets/app.js"></script>
</body>
</html>
