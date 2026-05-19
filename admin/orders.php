<?php

$page_title = "Orders Management";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH ORDERS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT

        orders.*,

        customers.fullname,
        customers.email,
        customers.phone

    FROM orders

    LEFT JOIN customers
        ON customers.id = orders.customer_id

    ORDER BY orders.id DESC
");

$orders = $stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">
                            Orders Management
                        </h3>

                        <p class="text-muted mb-0">
                            Manage customer orders & payments
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!--================================*
                ORDERS TABLE
        *==================================-->

        <div class="card">

            <div class="card-body">

                <h4 class="header-title mb-4">
                    Orders List
                </h4>

                <div class="table-responsive">

                    <table class="table table-hover"
                           id="ordersTable">

                        <thead>

                            <tr>

                                <th>Order No.</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Order Status</th>
                                <th>Delivery</th>
                                <th>Date</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach($orders as $order): ?>

                            <tr>

                                <!-- ORDER NUMBER -->

                                <td>

                                    <strong>

                                        <?php echo e($order['order_number']); ?>

                                    </strong>

                                </td>

                                <!-- CUSTOMER -->

                                <td>

                                    <strong>

                                        <?php echo e($order['fullname']); ?>

                                    </strong>

                                    <br>

                                    <small class="text-muted">

                                        <?php echo e($order['email']); ?>

                                    </small>

                                </td>

                                <!-- TOTAL -->

                                <td>

                                    ₦<?php echo number_format($order['total_amount'], 2); ?>

                                </td>

                                <!-- PAYMENT STATUS -->

                                <td>

                                    <?php

                                    $payment_status = $order['payment_status'];

                                    ?>

                                    <span class="badge

                                        <?php

                                        if($payment_status == 'Paid'){

                                            echo 'badge-success';

                                        } elseif($payment_status == 'Failed'){

                                            echo 'badge-danger';

                                        } else {

                                            echo 'badge-warning';

                                        }

                                        ?>">

                                        <?php echo e($payment_status); ?>

                                    </span>

                                </td>

                                <!-- ORDER STATUS -->

                                <td>

                                    <?php

                                    $order_status = $order['order_status'];

                                    ?>

                                    <span class="badge

                                        <?php

                                        if($order_status == 'Delivered'){

                                            echo 'badge-success';

                                        } elseif($order_status == 'Cancelled'){

                                            echo 'badge-danger';

                                        } elseif($order_status == 'Processing'){

                                            echo 'badge-info';

                                        } else {

                                            echo 'badge-warning';

                                        }

                                        ?>">

                                        <?php echo e($order_status); ?>

                                    </span>

                                </td>

                                <!-- DELIVERY -->

                                <td>

                                    <?php

                                    $delivery_status = $order['delivery_status'];

                                    ?>

                                    <span class="badge

                                        <?php

                                        if($delivery_status == 'Delivered'){

                                            echo 'badge-success';

                                        } elseif($delivery_status == 'Shipped'){

                                            echo 'badge-info';

                                        } else {

                                            echo 'badge-warning';

                                        }

                                        ?>">

                                        <?php echo e($delivery_status); ?>

                                    </span>

                                </td>

                                <!-- DATE -->

                                <td>

                                    <?php echo date('d M Y', strtotime($order['ordered_at'])); ?>

                                </td>

                                <!-- ACTIONS -->

                                <td>

                                    <a href="view-order?id=<?php echo $order['id']; ?>"
                                       class="btn btn-sm btn-primary">

                                        View

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "inc/footer.php"; ?>

<script>

$(document).ready(function(){

    /*
    |--------------------------------------------------------------------------
    | ORDERS DATATABLE
    |--------------------------------------------------------------------------
    */

    $('#ordersTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        autoWidth: false

    });

});

</script>