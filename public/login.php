<?php

require_once __DIR__ . '/../app/auth.php';

start_session();

if (is_logged_in()) {

    header('Location: index.php');
    exit;

}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');

    $password = trim($_POST['password'] ?? '');


    if (login($email, $password)) {

        set_flash(
            'success',
            'Connexion réussie.'
        );

        header('Location: index.php');

        exit;

    } else {

        set_flash(
            'error',
            'Email ou mot de passe incorrect.'
        );

    }

}


$flash = get_flash();

?>


<!doctype html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">


    <h1>Connexion</h1>


    <?php if ($flash): ?>

        <div class="alert <?= e($flash['type']) ?>">

            <?= e($flash['message']) ?>

        </div>

    <?php endif; ?>


    <form method="post">


        <label>
            Email
        </label>

        <input
            type="email"
            name="email"
            required
        >
        <label>
            Mot de passe
        </label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit">
            Se connecter
        </button>
    </form>
</div>

</body>
</html>
