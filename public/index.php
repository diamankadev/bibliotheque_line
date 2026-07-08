<?php
require_once __DIR__ . '/../app/helpers.php';
$pdo = require __DIR__ . '/../app/db.php';

start_session();

$flash = get_flash();

$recherche = trim($_POST['recherche'] ?? '');

if ($recherche !== '') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM livres
        WHERE titre LIKE :titre
        OR auteur LIKE :auteur
        ORDER BY id DESC
    ");

    $stmt->execute([
        ':titre' => "%$recherche%",
        ':auteur' => "%$recherche%"
    ]);

    $rows = $stmt->fetchAll();

} else {

    $rows = $pdo->query("
        SELECT *
        FROM livres
        ORDER BY id DESC
    ")->fetchAll();

}
?>

<!doctype html>
<html lang="fr">

<head>

    <meta charset="utf-8">
    <title>Bibliothèque en ligne</title>
    <link rel="stylesheet" href="assets/style.css">

</head>
<body>

<div class="container">
    <h1>📚 Bibliothèque en ligne</h1>

    <p>
        Bienvenue dans notre bibliothèque en ligne.
        Vous pouvez rechercher un livre par son titre ou son auteur,
        consulter ses informations, ajouter un nouveau livre,
        modifier ses informations ou le supprimer.
    </p>

    <?php if ($flash): ?>

        <div class="alert <?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>

    <?php endif; ?>

    <form method="post">

        <input
            type="text"
            name="recherche"
            placeholder="Rechercher un livre ou un auteur..."
            value="<?= e($recherche) ?>"
        >

        <button type="submit">
            Rechercher
        </button>

    </form>

    <br>

    <p>
        <a class="btn" href="create.php">
            + Ajouter un livre
        </a>
    </p>

    <table>

        <thead>

        <tr>

            <th>ID</th>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Maison d'édition</th>
            <th>Exemplaires</th>
            <th>Actions</th>

        </tr>

        </thead>

        <tbody>

        <?php if ($rows): ?>

            <?php foreach ($rows as $r): ?>

                <tr>

                    <td><?= e($r['id']) ?></td>

                    <td><?= e($r['titre']) ?></td>

                    <td><?= e($r['auteur']) ?></td>

                    <td><?= e($r['maison_edition']) ?></td>

                    <td><?= e($r['nombre_exemplaire']) ?></td>

                    <td>

                        <a href="show.php?id=<?= e($r['id']) ?>">
                            Voir
                        </a>

                        |

                        <a href="edit.php?id=<?= e($r['id']) ?>">
                            Modifier
                        </a>

                        |

                        <a 
                            class="delete-link"
                            href="delete.php?id=<?= e($r['id']) ?>"
                        >
                            Supprimer
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="6">
                    Aucun livre trouvé.
                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<script src="assets/app.js"></script>

</body>
</html>
