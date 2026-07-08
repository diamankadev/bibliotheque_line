<?php

require_once __DIR__ . '/../app/auth.php';

logout();

set_flash(
    'success',
    'Vous êtes déconnecté avec succès.'
);

header('Location: login.php');

exit;

