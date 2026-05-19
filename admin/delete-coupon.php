<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| COUPON ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid coupon.";

    header("Location: coupons");
    exit;

}

/*
|--------------------------------------------------------------------------
| CHECK COUPON
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM coupons
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$coupon = $stmt->fetch();

if(!$coupon){

    $_SESSION['error'] = "Coupon not found.";

    header("Location: coupons");
    exit;

}

/*
|--------------------------------------------------------------------------
| DELETE COUPON
|--------------------------------------------------------------------------
*/

$delete = $pdo->prepare("
    DELETE FROM coupons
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

$_SESSION['success'] = "Coupon deleted successfully.";

header("Location: coupons");
exit;

?>