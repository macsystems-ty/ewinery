<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: inventory");
    exit;

}

/*
|--------------------------------------------------------------------------
| INPUTS
|--------------------------------------------------------------------------
*/

$product_id = $_POST['product_id'] ?? '';

$adjustment = (int)($_POST['adjustment'] ?? 0);

$note = trim($_POST['note'] ?? '');

/*
|--------------------------------------------------------------------------
| VALIDATE
|--------------------------------------------------------------------------
*/

if(empty($product_id)){

    $_SESSION['error'] = "Invalid product.";

    header("Location: inventory");
    exit;

}

if($adjustment == 0){

    $_SESSION['error'] = "Adjustment value cannot be zero.";

    header("Location: inventory");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH PRODUCT
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM products
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $product_id
]);

$product = $stmt->fetch();

if(!$product){

    $_SESSION['error'] = "Product not found.";

    header("Location: inventory");
    exit;

}

/*
|--------------------------------------------------------------------------
| CALCULATE STOCK
|--------------------------------------------------------------------------
*/

$quantity_before = $product['quantity'];

$new_quantity = $quantity_before + $adjustment;

/*
|--------------------------------------------------------------------------
| PREVENT NEGATIVE STOCK
|--------------------------------------------------------------------------
*/

if($new_quantity < 0){

    $_SESSION['error'] = "Stock cannot go below zero.";

    header("Location: inventory");
    exit;

}

/*
|--------------------------------------------------------------------------
| UPDATE PRODUCT STOCK
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE products
    SET quantity = :quantity
    WHERE id = :id
");

$update->execute([

    ':quantity' => $new_quantity,

    ':id' => $product_id

]);

/*
|--------------------------------------------------------------------------
| ACTION TYPE
|--------------------------------------------------------------------------
*/

$action_type = $adjustment > 0
    ? 'Stock Increased'
    : 'Stock Reduced';

/*
|--------------------------------------------------------------------------
| INSERT INVENTORY LOG
|--------------------------------------------------------------------------
*/

$log = $pdo->prepare("
    INSERT INTO inventory_logs (

        product_id,
        quantity_before,
        quantity_changed,
        quantity_after,
        action_type,
        note

    ) VALUES (

        :product_id,
        :quantity_before,
        :quantity_changed,
        :quantity_after,
        :action_type,
        :note

    )
");

$log->execute([

    ':product_id' => $product_id,

    ':quantity_before' => $quantity_before,

    ':quantity_changed' => $adjustment,

    ':quantity_after' => $new_quantity,

    ':action_type' => $action_type,

    ':note' => $note

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Inventory updated successfully.";

header("Location: inventory");
exit;

?>