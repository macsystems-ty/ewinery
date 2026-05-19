<?php

$page_title = "View Order";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| ORDER ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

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

    $_SESSION['error'] = "Order not found.";

    header("Location: orders");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH ORDER ITEMS
|--------------------------------------------------------------------------
*/

$items_stmt = $pdo->prepare("
    SELECT

        order_items.*,

        products.product_image

    FROM order_items

    LEFT JOIN products
        ON products.id = order_items.product_id

    WHERE order_items.order_id = :order_id
");

$items_stmt->execute([
    ':order_id' => $id
]);

$order_items = $items_stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">

                            Order Details

                        </h3>

                        <p class="text-muted mb-0">

                            Order #<?php echo e($order['order_number']); ?>

                        </p>

                    </div>

                    <a href="orders"
                       class="btn btn-dark">

                        Back to Orders

                    </a>

                </div>

            </div>

        </div>

        <div class="row">

            <!--================================*
                    ORDER INFORMATION
            *==================================-->

            <div class="col-lg-8">

                <!-- ORDER ITEMS -->

                <div class="card mb-4">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Ordered Products
                            <a href="invoice?id=<?php echo $order['id']; ?>"
                                target="_blank"
                                class="btn btn-success">

                                    View Invoice

                                </a>

                        </h4>

                        <div class="table-responsive">

                            <table class="table table-hover">

                                <thead>

                                    <tr>

                                        <th>Image</th>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php foreach($order_items as $item): ?>

                                    <tr>

                                        <!-- IMAGE -->

                                        <td>

                                            <?php if(!empty($item['product_image'])): ?>

                                                <img src="uploads/products/<?php echo $item['product_image']; ?>"
                                                     width="60"
                                                     height="60"
                                                     style="object-fit:cover;border-radius:10px;">

                                            <?php else: ?>

                                                <img src="images/no-image.png"
                                                     width="60"
                                                     height="60"
                                                     style="object-fit:cover;border-radius:10px;">

                                            <?php endif; ?>

                                        </td>

                                        <!-- PRODUCT -->

                                        <td>

                                            <?php echo e($item['product_name']); ?>

                                        </td>

                                        <!-- PRICE -->

                                        <td>

                                            ₦<?php echo number_format($item['product_price'], 2); ?>

                                        </td>

                                        <!-- QUANTITY -->

                                        <td>

                                            <?php echo $item['quantity']; ?>

                                        </td>

                                        <!-- TOTAL -->

                                        <td>

                                            ₦<?php echo number_format($item['total_price'], 2); ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                <!-- ORDER TOTALS -->

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Order Summary

                        </h4>

                        <table class="table">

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

            </div>

            <!--================================*
                    CUSTOMER + STATUS
            *==================================-->

            <div class="col-lg-4">

                <!-- CUSTOMER -->

                <div class="card mb-4">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Customer Information

                        </h4>

                        <p>

                            <strong>Name:</strong><br>

                            <?php echo e($order['fullname']); ?>

                        </p>

                        <p>

                            <strong>Email:</strong><br>

                            <?php echo e($order['email']); ?>

                        </p>

                        <p>

                            <strong>Phone:</strong><br>

                            <?php echo e($order['phone']); ?>

                        </p>

                        <p>

                            <strong>Delivery Address:</strong><br>

                            <?php echo nl2br(e($order['delivery_address'])); ?>

                        </p>

                    </div>

                </div>

                <!-- ORDER DETAILS -->

                <div class="card mb-4">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Order Information

                        </h4>

                        <p>

                            <strong>Payment Method:</strong><br>

                            <?php echo e($order['payment_method']); ?>

                        </p>

                        <p>

                            <strong>Payment Gateway:</strong><br>

                            <?php echo e($order['payment_gateway']); ?>

                        </p>

                        <p>

                            <strong>Payment Reference:</strong><br>

                            <?php echo e($order['payment_reference']); ?>

                        </p>

                        <p>

                            <strong>Order Date:</strong><br>

                            <?php echo date('d M Y h:i A', strtotime($order['ordered_at'])); ?>

                        </p>

                    </div>

                </div>
                <!-- ORDER TIMELINE -->

                <div class="card mb-4">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Order Timeline

                        </h4>

                        <?php if(count($order_logs) > 0): ?>

                            <div class="timeline">

                                <?php foreach($order_logs as $log): ?>

                                    <div class="timeline-item mb-4">

                                        <div class="d-flex">

                                            <!-- ICON -->

                                            <div class="mr-3">

                                                <div style="
                                                    width:14px;
                                                    height:14px;
                                                    background:#7367f0;
                                                    border-radius:50%;
                                                    margin-top:6px;
                                                "></div>

                                            </div>

                                            <!-- CONTENT -->

                                            <div style="
                                                border-left:2px solid #eee;
                                                padding-left:20px;
                                                margin-left:-8px;
                                            ">

                                                <!-- ORDER STATUS -->

                                                <?php if(
                                                    $log['old_order_status'] != $log['new_order_status']
                                                ): ?>

                                                    <p class="mb-1">

                                                        <strong>

                                                            Order Status:

                                                        </strong>

                                                        <?php echo e($log['old_order_status']); ?>

                                                        →

                                                        <span class="text-primary">

                                                            <?php echo e($log['new_order_status']); ?>

                                                        </span>

                                                    </p>

                                                <?php endif; ?>

                                                <!-- PAYMENT STATUS -->

                                                <?php if(
                                                    $log['old_payment_status'] != $log['new_payment_status']
                                                ): ?>

                                                    <p class="mb-1">

                                                        <strong>

                                                            Payment:

                                                        </strong>

                                                        <?php echo e($log['old_payment_status']); ?>

                                                        →

                                                        <span class="text-success">

                                                            <?php echo e($log['new_payment_status']); ?>

                                                        </span>

                                                    </p>

                                                <?php endif; ?>

                                                <!-- DELIVERY STATUS -->

                                                <?php if(
                                                    $log['old_delivery_status'] != $log['new_delivery_status']
                                                ): ?>

                                                    <p class="mb-1">

                                                        <strong>

                                                            Delivery:

                                                        </strong>

                                                        <?php echo e($log['old_delivery_status']); ?>

                                                        →

                                                        <span class="text-info">

                                                            <?php echo e($log['new_delivery_status']); ?>

                                                        </span>

                                                    </p>

                                                <?php endif; ?>

                                                <!-- DATE -->

                                                <small class="text-muted">

                                                    <?php echo date('d M Y h:i A', strtotime($log['created_at'])); ?>

                                                </small>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <p class="text-muted mb-0">

                                No order activity yet.

                            </p>

                        <?php endif; ?>

                    </div>

                </div>
                <!-- STATUS UPDATE -->

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Update Status

                        </h4>

                        <form action="update-order-status"
                              method="POST">

                            <!-- ORDER ID -->

                            <input type="hidden"
                                   name="order_id"
                                   value="<?php echo $order['id']; ?>">

                            <!-- ORDER STATUS -->

                            <div class="form-group">

                                <label>
                                    Order Status
                                </label>

                                <select class="form-control"
                                        name="order_status">

                                    <option value="Pending"
                                        <?php if($order['order_status'] == 'Pending') echo 'selected'; ?>>

                                        Pending

                                    </option>

                                    <option value="Processing"
                                        <?php if($order['order_status'] == 'Processing') echo 'selected'; ?>>

                                        Processing

                                    </option>

                                    <option value="Shipped"
                                        <?php if($order['order_status'] == 'Shipped') echo 'selected'; ?>>

                                        Shipped

                                    </option>

                                    <option value="Delivered"
                                        <?php if($order['order_status'] == 'Delivered') echo 'selected'; ?>>

                                        Delivered

                                    </option>

                                    <option value="Cancelled"
                                        <?php if($order['order_status'] == 'Cancelled') echo 'selected'; ?>>

                                        Cancelled

                                    </option>

                                </select>

                            </div>

                            <!-- PAYMENT STATUS -->

                            <div class="form-group">

                                <label>
                                    Payment Status
                                </label>

                                <select class="form-control"
                                        name="payment_status">

                                    <option value="Pending"
                                        <?php if($order['payment_status'] == 'Pending') echo 'selected'; ?>>

                                        Pending

                                    </option>

                                    <option value="Paid"
                                        <?php if($order['payment_status'] == 'Paid') echo 'selected'; ?>>

                                        Paid

                                    </option>

                                    <option value="Failed"
                                        <?php if($order['payment_status'] == 'Failed') echo 'selected'; ?>>

                                        Failed

                                    </option>

                                </select>

                            </div>

                            <!-- DELIVERY STATUS -->

                            <div class="form-group">

                                <label>
                                    Delivery Status
                                </label>

                                <select class="form-control"
                                        name="delivery_status">

                                    <option value="Pending"
                                        <?php if($order['delivery_status'] == 'Pending') echo 'selected'; ?>>

                                        Pending

                                    </option>

                                    <option value="Shipped"
                                        <?php if($order['delivery_status'] == 'Shipped') echo 'selected'; ?>>

                                        Shipped

                                    </option>

                                    <option value="Delivered"
                                        <?php if($order['delivery_status'] == 'Delivered') echo 'selected'; ?>>

                                        Delivered

                                    </option>

                                </select>

                            </div>

                            <!-- BUTTON -->

                            <button type="submit"
                                    class="btn btn-primary btn-block">

                                Update Order Status

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "inc/footer.php"; ?>