<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: coupons");
    exit;

}

/*
|--------------------------------------------------------------------------
| INPUTS
|--------------------------------------------------------------------------
*/

$id = $_POST['id'] ?? '';

$coupon_code = strtoupper(trim($_POST['coupon_code'] ?? ''));

$discount_type = trim($_POST['discount_type'] ?? '');

$discount_value = trim($_POST['discount_value'] ?? '');

$minimum_order = trim($_POST['minimum_order'] ?? 0);

$usage_limit = trim($_POST['usage_limit'] ?? 0);

$start_date = trim($_POST['start_date'] ?? '');

$expiry_date = trim($_POST['expiry_date'] ?? '');

$status = trim($_POST['status'] ?? 'Active');

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if(
    empty($id) ||
    trim($coupon_code) == '' ||
    trim($discount_type) == '' ||
    trim($discount_value) == ''
){

    $_SESSION['error'] = "Please fill all required fields.";

    header("Location: edit-coupon?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| CHECK DUPLICATE CODE
|--------------------------------------------------------------------------
*/

$check = $pdo->prepare("
    SELECT id
    FROM coupons
    WHERE coupon_code = :coupon_code
    AND id != :id
    LIMIT 1
");

$check->execute([

    ':coupon_code' => $coupon_code,

    ':id' => $id

]);

if($check->rowCount() > 0){

    $_SESSION['error'] = "Coupon code already exists.";

    header("Location: edit-coupon?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| UPDATE COUPON
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE coupons SET

        coupon_code = :coupon_code,
        discount_type = :discount_type,
        discount_value = :discount_value,
        minimum_order = :minimum_order,
        usage_limit = :usage_limit,
        start_date = :start_date,
        expiry_date = :expiry_date,
        status = :status

    WHERE id = :id
");

$update->execute([

    ':coupon_code' => $coupon_code,

    ':discount_type' => $discount_type,

    ':discount_value' => $discount_value,

    ':minimum_order' => $minimum_order,

    ':usage_limit' => $usage_limit,

    ':start_date' => !empty($start_date)
        ? $start_date
        : null,

    ':expiry_date' => !empty($expiry_date)
        ? $expiry_date
        : null,

    ':status' => $status,

    ':id' => $id

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Coupon updated successfully.";

header("Location: coupons");
exit;

?>