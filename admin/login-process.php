<?php

require_once "../inc/connect.php";
require_once "../inc/session.php";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if(empty($username) || empty($password)){

        $_SESSION['error'] = "All fields are required.";

        header("Location: login");
        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | CHECK ADMIN
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        SELECT * FROM admins
        WHERE username = :username
        OR email = :username
        LIMIT 1
    ");

    $stmt->execute([
        ':username' => $username
    ]);

    $admin = $stmt->fetch();

    /*
    |--------------------------------------------------------------------------
    | ACCOUNT EXISTS
    |--------------------------------------------------------------------------
    */

    if(!$admin){

        $_SESSION['error'] = "Admin account does not exist.";

        header("Location: login");
        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY PASSWORD
    |--------------------------------------------------------------------------
    */

    if(!password_verify($password, $admin['password'])){

        $_SESSION['error'] = "Incorrect password.";

        header("Location: login");
        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | ACCOUNT STATUS
    |--------------------------------------------------------------------------
    */

    if(isset($admin['status']) && $admin['status'] !== 'Active'){

        $_SESSION['error'] = "Your account is inactive.";

        header("Location: login");
        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN SUCCESS
    |--------------------------------------------------------------------------
    */

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['fullname'];
    $_SESSION['admin_username'] = $admin['username'];

    /*
    |--------------------------------------------------------------------------
    | UPDATE LAST LOGIN
    |--------------------------------------------------------------------------
    */

    $update = $pdo->prepare("
        UPDATE admins
        SET last_login = NOW()
        WHERE id = :id
    ");

    $update->execute([
        ':id' => $admin['id']
    ]);

    header("Location: dashboard");
    exit;

}
?>