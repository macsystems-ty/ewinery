<?php

$page_title = "Delivery Management";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH DELIVERIES
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT

        delivery_tracking.*,

        orders.order_number,
        orders.total_amount,

        customers.fullname,
        customers.phone

    FROM delivery_tracking

    LEFT JOIN orders
        ON orders.id = delivery_tracking.order_id

    LEFT JOIN customers
        ON customers.id = orders.customer_id

    ORDER BY delivery_tracking.id DESC
");

$deliveries = $stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <h3 class="mb-1">

                    Delivery Management

                </h3>

                <p class="text-muted mb-0">

                    Track and manage order deliveries

                </p>

            </div>

        </div>

        <!--================================*
                DELIVERY TABLE
        *==================================-->

        <div class="card">

            <div class="card-body">

                <h4 class="header-title mb-4">

                    Shipment Tracking

                </h4>

                <div class="table-responsive">

                    <table class="table table-hover"
                           id="deliveryTable">

                        <thead>

                            <tr>

                                <th>Order</th>
                                <th>Customer</th>
                                <th>Tracking</th>
                                <th>Courier</th>
                                <th>Status</th>
                                <th>Location</th>
                                <th>ETA</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php if(count($deliveries) > 0): ?>

                            <?php foreach($deliveries as $delivery): ?>

                                <tr>

                                    <!-- ORDER -->

                                    <td>

                                        <strong>

                                            #<?php echo e($delivery['order_number']); ?>

                                        </strong>

                                        <br>

                                        <small class="text-muted">

                                            ₦<?php echo number_format($delivery['total_amount'], 2); ?>

                                        </small>

                                    </td>

                                    <!-- CUSTOMER -->

                                    <td>

                                        <?php echo e($delivery['fullname']); ?>

                                        <br>

                                        <small class="text-muted">

                                            <?php echo e($delivery['phone']); ?>

                                        </small>

                                    </td>

                                    <!-- TRACKING -->

                                    <td>

                                        <?php echo !empty($delivery['tracking_number'])
                                            ? e($delivery['tracking_number'])
                                            : 'N/A'; ?>

                                    </td>

                                    <!-- COURIER -->

                                    <td>

                                        <?php echo !empty($delivery['delivery_company'])
                                            ? e($delivery['delivery_company'])
                                            : 'N/A'; ?>

                                    </td>

                                    <!-- STATUS -->

                                    <td>

                                        <?php

                                        $status =
                                            $delivery['delivery_status'];

                                        ?>

                                        <?php if($status == 'Delivered'): ?>

                                            <span class="badge badge-success">

                                                Delivered

                                            </span>

                                        <?php elseif($status == 'In Transit'): ?>

                                            <span class="badge badge-info">

                                                In Transit

                                            </span>

                                        <?php elseif($status == 'Shipped'): ?>

                                            <span class="badge badge-primary">

                                                Shipped

                                            </span>

                                        <?php elseif($status == 'Failed'): ?>

                                            <span class="badge badge-danger">

                                                Failed

                                            </span>

                                        <?php else: ?>

                                            <span class="badge badge-warning">

                                                Pending

                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- LOCATION -->

                                    <td>

                                        <?php echo !empty($delivery['current_location'])
                                            ? e($delivery['current_location'])
                                            : 'N/A'; ?>

                                    </td>

                                    <!-- ETA -->

                                    <td>

                                        <?php echo !empty($delivery['estimated_delivery'])
                                            ? date('d M Y h:i A', strtotime($delivery['estimated_delivery']))
                                            : 'N/A'; ?>

                                    </td>

                                    <!-- ACTIONS -->

                                    <td>

                                        <a href="update-delivery?id=<?php echo $delivery['id']; ?>"
                                           class="btn btn-sm btn-info">

                                            Update

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>
                        <?php endif; ?>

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
    | DATATABLE
    |--------------------------------------------------------------------------
    */

    $('#deliveryTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        autoWidth: false

    });

});

</script>

<?php include "inc/scripts.php"; ?>