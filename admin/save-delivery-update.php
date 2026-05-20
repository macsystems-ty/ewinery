<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: delivery-management");
    exit;

}

/*
|--------------------------------------------------------------------------
| INPUTS
|--------------------------------------------------------------------------
*/

$id = $_POST['id'] ?? '';

$tracking_number =
    trim($_POST['tracking_number'] ?? '');

$delivery_company =
    trim($_POST['delivery_company'] ?? '');

$delivery_status =
    trim($_POST['delivery_status'] ?? 'Pending');

$current_location =
    trim($_POST['current_location'] ?? '');

$estimated_delivery =
    trim($_POST['estimated_delivery'] ?? '');

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if(empty($id)){

    $_SESSION['error'] = "Invalid delivery.";

    header("Location: delivery-management");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH DELIVERY
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM delivery_tracking
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$delivery = $stmt->fetch();

if(!$delivery){

    $_SESSION['error'] = "Delivery record not found.";

    header("Location: delivery-management");
    exit;

}

/*
|--------------------------------------------------------------------------
| DELIVERED DATE
|--------------------------------------------------------------------------
*/

$delivered_at = null;

if($delivery_status == 'Delivered'){

    $delivered_at = date('Y-m-d H:i:s');

}

/*
|--------------------------------------------------------------------------
| UPDATE DELIVERY
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE delivery_tracking SET

        tracking_number = :tracking_number,
        delivery_company = :delivery_company,
        delivery_status = :delivery_status,
        current_location = :current_location,
        estimated_delivery = :estimated_delivery,
        delivered_at = :delivered_at

    WHERE id = :id
");

$update->execute([

    ':tracking_number' => $tracking_number,

    ':delivery_company' => $delivery_company,

    ':delivery_status' => $delivery_status,

    ':current_location' => $current_location,

    ':estimated_delivery' =>
        !empty($estimated_delivery)
        ? $estimated_delivery
        : null,

    ':delivered_at' => $delivered_at,

    ':id' => $id

]);

/*
|--------------------------------------------------------------------------
| UPDATE ORDERS TABLE
|--------------------------------------------------------------------------
*/

$orderUpdate = $pdo->prepare("
    UPDATE orders
    SET delivery_status = :delivery_status
    WHERE id = :order_id
");

$orderUpdate->execute([

    ':delivery_status' => $delivery_status,

    ':order_id' => $delivery['order_id']

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] =
    "Delivery updated successfully.";

header("Location: delivery-management");
exit;

?>