<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| REVIEW ID + STATUS
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

$status = trim($_GET['status'] ?? 'Pending');

/*
|--------------------------------------------------------------------------
| VALIDATE
|--------------------------------------------------------------------------
*/

if(empty($id)){

    $_SESSION['error'] = "Invalid review.";

    header("Location: reviews");
    exit;

}

/*
|--------------------------------------------------------------------------
| ALLOWED STATUSES
|--------------------------------------------------------------------------
*/

$allowed_statuses = [

    'Pending',
    'Approved',
    'Rejected'

];

if(!in_array($status, $allowed_statuses)){

    $_SESSION['error'] = "Invalid review status.";

    header("Location: reviews");
    exit;

}

/*
|--------------------------------------------------------------------------
| UPDATE REVIEW
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE reviews
    SET review_status = :review_status
    WHERE id = :id
");

$update->execute([

    ':review_status' => $status,

    ':id' => $id

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Review status updated successfully.";

header("Location: reviews");
exit;

?>