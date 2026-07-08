<?php

require_once __DIR__ . '/helpers.php';


function is_logged_in()
{
    start_session();

    return isset($_SESSION['user']);
}


function login($email, $password)
{
    $pdo = require __DIR__ . '/db.php';

    start_session();


    $stmt = $pdo->prepare("
        SELECT *
        FROM users
        WHERE email = ?
    ");


    $stmt->execute([$email]);


    $user = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($user && $password === $user['password']) {

        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email']
        ];

        return true;
    }


    return false;
}


function require_login()
{
    if (!is_logged_in()) {

        set_flash(
            'error',
            'Veuillez vous connecter.'
        );

        header('Location: login.php');

        exit;
    }
}


function logout()
{
    start_session();

    unset($_SESSION['user']);

    session_destroy();
}

