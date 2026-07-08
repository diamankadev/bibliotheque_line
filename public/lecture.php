
<?php

require_once __DIR__ . '/../app/helpers.php';

$pdo = require __DIR__ . '/../app/db.php';

start_session();

$id = $_POST['id'] ?? '';

if (!$id || !is_numeric($id)) {

    set_flash('error', 'Livre invalide.');

    header('Location: index.php');
    exit;
}


$stmt = $pdo->prepare("
    SELECT *
    FROM livres
    WHERE id = ?
");

$stmt->execute([$id]);

$livre = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$livre) {

    set_flash('error', 'Livre introuvable.');

    header('Location: index.php');
    exit;
}


if (!isset($_SESSION['wishlist'])) {

    $_SESSION['wishlist'] = [];

}


$existe = false;


foreach ($_SESSION['wishlist'] as $item) {

    if ($item['id'] == $livre['id']) {

        $existe = true;
        break;

    }

}


if (!$existe) {

    $_SESSION['wishlist'][] = [

        'id' => $livre['id'],
        'titre' => $livre['titre'],
        'auteur' => $livre['auteur']

    ];

    set_flash(
        'success',
        'Livre ajouté à votre liste de lecture.'
    );

} else {

    set_flash(
        'error',
        'Ce livre est déjà dans votre liste de lecture.'
    );

}


header('Location: wishlist.php');
exit;

