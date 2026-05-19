<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| REVIEW ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid review.";

    header("Location: reviews");
    exit;

}

/*
|--------------------------------------------------------------------------
| CHECK REVIEW
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM reviews
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$review = $stmt->fetch();

if(!$review){

    $_SESSION['error'] = "Review not found.";

    header("Location: reviews");
    exit;

}

/*
|--------------------------------------------------------------------------
| DELETE REVIEW
|--------------------------------------------------------------------------
*/

$delete = $pdo->prepare("
    DELETE FROM reviews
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

$_SESSION['success'] = "Review deleted successfully.";

header("Location: reviews");
exit;

?>