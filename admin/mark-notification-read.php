<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| NOTIFICATION ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid notification.";

    header("Location: notifications");
    exit;

}

/*
|--------------------------------------------------------------------------
| UPDATE NOTIFICATION
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE notifications
    SET is_read = 1
    WHERE id = :id
");

$update->execute([
    ':id' => $id
]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Notification marked as read.";

header("Location: notifications");
exit;

?>