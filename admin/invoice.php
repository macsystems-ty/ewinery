<?php

$page_title = "Invoice";

require_once "inc/auth.php";
require_once "../inc/connect.php";
require_once "../inc/functions.php";

/*
|--------------------------------------------------------------------------
| ORDER ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    die("Invalid invoice.");

}

/*
|--------------------------------------------------------------------------
| FETCH ORDER
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT

        orders.*,

        customers.fullname,
        customers.email,
        customers.phone

    FROM orders

    LEFT JOIN customers
        ON customers.id = orders.customer_id

    WHERE orders.id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$order = $stmt->fetch();

if(!$order){

    die("Invoice not found.");

}

/*
|--------------------------------------------------------------------------
| FETCH ORDER ITEMS
|--------------------------------------------------------------------------
*/

$items_stmt = $pdo->prepare("
    SELECT *
    FROM order_items
    WHERE order_id = :order_id
");

$items_stmt->execute([
    ':order_id' => $id
]);

$order_items = $items_stmt->fetchAll();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>

        Invoice - <?php echo e($order['order_number']); ?>

    </title>

    <link rel="stylesheet"
          href="css/bootstrap.min.css">

    <style>

        body{

            background:#f5f5f5;
            font-family:Arial, sans-serif;

        }

        .invoice-box{

            background:#fff;
            padding:40px;
            margin:40px auto;
            max-width:1000px;
            border-radius:10px;

        }

        .invoice-title{

            font-size:32px;
            font-weight:bold;

        }

        .table th{

            background:#f8f9fa;

        }

        @media print{

            .no-print{

                display:none;

            }

            body{

                background:#fff;

            }

            .invoice-box{

                margin:0;
                box-shadow:none;

            }

        }

    </style>

</head>

<body>

<div class="container">

    <div class="invoice-box">

        <!--================================*
                TOP SECTION
        *==================================-->

        <div class="d-flex justify-content-between align-items-center mb-5">

            <div>

                <h1 class="invoice-title">

                    EWINERY

                </h1>

                <p class="mb-0">

                    Premium Wine & Drinks Store

                </p>

            </div>

            <div class="text-right">

                <h4>

                    INVOICE

                </h4>

                <p class="mb-0">

                    Order #<?php echo e($order['order_number']); ?>

                </p>

                <p class="mb-0">

                    <?php echo date('d M Y', strtotime($order['ordered_at'])); ?>

                </p>

            </div>

        </div>

        <!--================================*
                CUSTOMER INFO
        *==================================-->

        <div class="row mb-5">

            <div class="col-md-6">

                <h5>

                    Billing Information

                </h5>

                <p class="mb-1">

                    <strong>

                        <?php echo e($order['fullname']); ?>

                    </strong>

                </p>

                <p class="mb-1">

                    <?php echo e($order['email']); ?>

                </p>

                <p class="mb-1">

                    <?php echo e($order['phone']); ?>

                </p>

                <p class="mb-0">

                    <?php echo nl2br(e($order['delivery_address'])); ?>

                </p>

            </div>

            <div class="col-md-6 text-right">

                <h5>

                    Payment Information

                </h5>

                <p class="mb-1">

                    <strong>Method:</strong>

                    <?php echo e($order['payment_method']); ?>

                </p>

                <p class="mb-1">

                    <strong>Status:</strong>

                    <?php echo e($order['payment_status']); ?>

                </p>

                <p class="mb-0">

                    <strong>Reference:</strong>

                    <?php echo e($order['payment_reference']); ?>

                </p>

            </div>

        </div>

        <!--================================*
                ORDER ITEMS
        *==================================-->

        <div class="table-responsive mb-5">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach($order_items as $item): ?>

                    <tr>

                        <td>

                            <?php echo e($item['product_name']); ?>

                        </td>

                        <td>

                            ₦<?php echo number_format($item['product_price'], 2); ?>

                        </td>

                        <td>

                            <?php echo $item['quantity']; ?>

                        </td>

                        <td>

                            ₦<?php echo number_format($item['total_price'], 2); ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <!--================================*
                TOTALS
        *==================================-->

        <div class="row justify-content-end">

            <div class="col-md-5">

                <table class="table table-bordered">

                    <tr>

                        <th>
                            Subtotal
                        </th>

                        <td>

                            ₦<?php echo number_format($order['subtotal'], 2); ?>

                        </td>

                    </tr>

                    <tr>

                        <th>
                            Delivery Fee
                        </th>

                        <td>

                            ₦<?php echo number_format($order['delivery_fee'], 2); ?>

                        </td>

                    </tr>

                    <tr>

                        <th>
                            Discount
                        </th>

                        <td>

                            ₦<?php echo number_format($order['discount'], 2); ?>

                        </td>

                    </tr>

                    <tr>

                        <th>
                            Total Amount
                        </th>

                        <td>

                            <strong>

                                ₦<?php echo number_format($order['total_amount'], 2); ?>

                            </strong>

                        </td>

                    </tr>

                </table>

            </div>

        </div>

        <!--================================*
                BUTTONS
        *==================================-->

        <div class="mt-5 no-print">

            <button onclick="window.print()"
                    class="btn btn-primary">

                Print Invoice

            </button>

            <a href="orders"
               class="btn btn-dark">

                Back to Orders

            </a>

        </div>

    </div>

</div>

</body>

</html>