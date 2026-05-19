<?php
error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', 1);
require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: orders");
    exit;

}

/*
|--------------------------------------------------------------------------
| INPUTS
|--------------------------------------------------------------------------
*/

$order_id = $_POST['order_id'] ?? '';

$order_status = trim($_POST['order_status'] ?? 'Pending');

$payment_status = trim($_POST['payment_status'] ?? 'Pending');

$delivery_status = trim($_POST['delivery_status'] ?? 'Pending');

/*
|--------------------------------------------------------------------------
| VALIDATE ORDER
|--------------------------------------------------------------------------
*/

if(empty($order_id)){

    $_SESSION['error'] = "Invalid order.";

    header("Location: orders");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH ORDER
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM orders
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $order_id
]);

$order = $stmt->fetch();

if(!$order){

    $_SESSION['error'] = "Order not found.";

    header("Location: orders");
    exit;

}

/*
|--------------------------------------------------------------------------
| UPDATE ORDER
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE orders SET

        order_status = :order_status,
        payment_status = :payment_status,
        delivery_status = :delivery_status

    WHERE id = :id
");

$update->execute([

    ':order_status' => $order_status,

    ':payment_status' => $payment_status,

    ':delivery_status' => $delivery_status,

    ':id' => $order_id

]);

/*
|--------------------------------------------------------------------------
| ORDER STATUS LOGS
|--------------------------------------------------------------------------
*/

if(
    $order['order_status'] != $order_status ||
    $order['payment_status'] != $payment_status ||
    $order['delivery_status'] != $delivery_status
){

    /*
    |--------------------------------------------------------------------------
    | CREATE LOG TABLE ENTRY
    |--------------------------------------------------------------------------
    */

    $log = $pdo->prepare("
        INSERT INTO order_status_logs (

            order_id,
            old_order_status,
            new_order_status,
            old_payment_status,
            new_payment_status,
            old_delivery_status,
            new_delivery_status,
            created_at

        ) VALUES (

            :order_id,
            :old_order_status,
            :new_order_status,
            :old_payment_status,
            :new_payment_status,
            :old_delivery_status,
            :new_delivery_status,
            NOW()

        )
    ");

    $log->execute([

        ':order_id' => $order_id,

        ':old_order_status' => $order['order_status'],

        ':new_order_status' => $order_status,

        ':old_payment_status' => $order['payment_status'],

        ':new_payment_status' => $payment_status,

        ':old_delivery_status' => $order['delivery_status'],

        ':new_delivery_status' => $delivery_status

    ]);

}

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Order status updated successfully.";

header("Location: view-order?id=".$order_id);
exit;

?>