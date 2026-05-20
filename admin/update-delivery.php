<?php

$page_title = "Update Delivery";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| DELIVERY ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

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
    SELECT

        delivery_tracking.*,

        orders.order_number,

        customers.fullname

    FROM delivery_tracking

    LEFT JOIN orders
        ON orders.id = delivery_tracking.order_id

    LEFT JOIN customers
        ON customers.id = orders.customer_id

    WHERE delivery_tracking.id = :id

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

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">

                            Update Delivery

                        </h3>

                        <p class="text-muted mb-0">

                            Manage shipment tracking & delivery

                        </p>

                    </div>

                    <a href="delivery-management"
                       class="btn btn-dark">

                        Back

                    </a>

                </div>

            </div>

        </div>

        <div class="row">

            <!--================================*
                    UPDATE FORM
            *==================================-->

            <div class="col-lg-7">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Delivery Information

                        </h4>

                        <form action="save-delivery-update"
                              method="POST">

                            <!-- DELIVERY ID -->

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $delivery['id']; ?>">

                            <!-- ORDER -->

                            <div class="form-group">

                                <label>
                                    Order Number
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="#<?php echo e($delivery['order_number']); ?>"
                                       readonly>

                            </div>

                            <!-- CUSTOMER -->

                            <div class="form-group">

                                <label>
                                    Customer
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="<?php echo e($delivery['fullname']); ?>"
                                       readonly>

                            </div>

                            <!-- TRACKING -->

                            <div class="form-group">

                                <label>
                                    Tracking Number
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="tracking_number"
                                       value="<?php echo e($delivery['tracking_number']); ?>">

                            </div>

                            <!-- COURIER -->

                            <div class="form-group">

                                <label>
                                    Delivery Company
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="delivery_company"
                                       value="<?php echo e($delivery['delivery_company']); ?>">

                            </div>

                            <!-- STATUS -->

                            <div class="form-group">

                                <label>
                                    Delivery Status
                                </label>

                                <select class="form-control"
                                        name="delivery_status">

                                    <option value="Pending"

                                        <?php if($delivery['delivery_status'] == 'Pending') echo 'selected'; ?>>

                                        Pending

                                    </option>

                                    <option value="Processing"

                                        <?php if($delivery['delivery_status'] == 'Processing') echo 'selected'; ?>>

                                        Processing

                                    </option>

                                    <option value="Shipped"

                                        <?php if($delivery['delivery_status'] == 'Shipped') echo 'selected'; ?>>

                                        Shipped

                                    </option>

                                    <option value="In Transit"

                                        <?php if($delivery['delivery_status'] == 'In Transit') echo 'selected'; ?>>

                                        In Transit

                                    </option>

                                    <option value="Delivered"

                                        <?php if($delivery['delivery_status'] == 'Delivered') echo 'selected'; ?>>

                                        Delivered

                                    </option>

                                    <option value="Failed"

                                        <?php if($delivery['delivery_status'] == 'Failed') echo 'selected'; ?>>

                                        Failed

                                    </option>

                                </select>

                            </div>

                            <!-- LOCATION -->

                            <div class="form-group">

                                <label>
                                    Current Location
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="current_location"
                                       value="<?php echo e($delivery['current_location']); ?>">

                            </div>

                            <!-- ETA -->

                            <div class="form-group">

                                <label>
                                    Estimated Delivery
                                </label>

                                <input type="datetime-local"
                                       class="form-control"
                                       name="estimated_delivery"
                                       value="<?php echo !empty($delivery['estimated_delivery']) ? date('Y-m-d\TH:i', strtotime($delivery['estimated_delivery'])) : ''; ?>">

                            </div>

                            <!-- BUTTON -->

                            <button type="submit"
                                    class="btn btn-primary btn-block">

                                Save Delivery Update

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <!--================================*
                    DELIVERY SUMMARY
            *==================================-->

            <div class="col-lg-5">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Delivery Summary

                        </h4>

                        <ul class="list-group">

                            <li class="list-group-item d-flex justify-content-between">

                                <strong>Status</strong>

                                <span>

                                    <?php echo e($delivery['delivery_status']); ?>

                                </span>

                            </li>

                            <li class="list-group-item d-flex justify-content-between">

                                <strong>Tracking</strong>

                                <span>

                                    <?php echo !empty($delivery['tracking_number'])
                                        ? e($delivery['tracking_number'])
                                        : 'N/A'; ?>

                                </span>

                            </li>

                            <li class="list-group-item d-flex justify-content-between">

                                <strong>Courier</strong>

                                <span>

                                    <?php echo !empty($delivery['delivery_company'])
                                        ? e($delivery['delivery_company'])
                                        : 'N/A'; ?>

                                </span>

                            </li>

                            <li class="list-group-item d-flex justify-content-between">

                                <strong>ETA</strong>

                                <span>

                                    <?php echo !empty($delivery['estimated_delivery'])
                                        ? date('d M Y', strtotime($delivery['estimated_delivery']))
                                        : 'N/A'; ?>

                                </span>

                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "inc/footer.php"; ?>