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
| CHECK NOTIFICATION
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM notifications
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$notification = $stmt->fetch();

if(!$notification){

    $_SESSION['error'] = "Notification not found.";

    header("Location: notifications");
    exit;

}

/*
|--------------------------------------------------------------------------
| DELETE NOTIFICATION
|--------------------------------------------------------------------------
*/

$delete = $pdo->prepare("
    DELETE FROM notifications
    WHERE id = :id
");

$delete->execute([
    ':id' => $id
]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Notification deleted successfully.";

header("Location: notifications");
exit;

?>