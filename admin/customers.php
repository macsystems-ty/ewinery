<?php

$page_title = "Customers Management";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH CUSTOMERS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT

        customers.*,

        COUNT(orders.id) AS total_orders,

        COALESCE(SUM(orders.total_amount), 0) AS total_spent

    FROM customers

    LEFT JOIN orders
        ON orders.customer_id = customers.id

    GROUP BY customers.id

    ORDER BY customers.id DESC
");

$customers = $stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">
                            Customers Management
                        </h3>

                        <p class="text-muted mb-0">
                            Manage customer accounts & activities
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!--================================*
                CUSTOMERS TABLE
        *==================================-->

        <div class="card">

            <div class="card-body">

                <h4 class="header-title mb-4">
                    Customers List
                </h4>

                <div class="table-responsive">

                    <table class="table table-hover"
                           id="customersTable">

                        <thead>

                            <tr>

                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Country</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                                <th>Status</th>
                                <th>Verified</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach($customers as $customer): ?>

                            <tr>

                                <!-- CUSTOMER -->

                                <td>

                                    <div class="d-flex align-items-center">

                                        <div class="mr-3">

                                            <?php if(!empty($customer['profile_image'])): ?>

                                                <img src="../uploads/customers/<?php echo $customer['profile_image']; ?>"
                                                     width="55"
                                                     height="55"
                                                     style="
                                                        object-fit:cover;
                                                        border-radius:50%;
                                                     ">

                                            <?php else: ?>

                                                <img src="images/user.png"
                                                     width="55"
                                                     height="55"
                                                     style="
                                                        object-fit:cover;
                                                        border-radius:50%;
                                                     ">

                                            <?php endif; ?>

                                        </div>

                                        <div>

                                            <strong>

                                                <?php echo e($customer['fullname']); ?>

                                            </strong>

                                            <br>

                                            <small class="text-muted">

                                                <?php echo e($customer['email']); ?>

                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <!-- PHONE -->

                                <td>

                                    <?php echo e($customer['phone']); ?>

                                </td>

                                <!-- COUNTRY -->

                                <td>

                                    <?php echo e($customer['country']); ?>

                                </td>

                                <!-- ORDERS -->

                                <td>

                                    <?php echo $customer['total_orders']; ?>

                                </td>

                                <!-- TOTAL SPENT -->

                                <td>

                                    ₦<?php echo number_format($customer['total_spent'], 2); ?>

                                </td>

                                <!-- STATUS -->

                                <td>

                                    <?php if($customer['account_status'] == 'Active'): ?>

                                        <span class="badge badge-success">

                                            Active

                                        </span>

                                    <?php else: ?>

                                        <span class="badge badge-danger">

                                            Suspended

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- VERIFIED -->

                                <td>

                                    <?php if($customer['email_verified'] == 1): ?>

                                        <span class="badge badge-success">

                                            Verified

                                        </span>

                                    <?php else: ?>

                                        <span class="badge badge-warning">

                                            Pending

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- ACTIONS -->

                                <td>

                                    <a href="view-customer?id=<?php echo $customer['id']; ?>"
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
    | CUSTOMERS DATATABLE
    |--------------------------------------------------------------------------
    */

    $('#customersTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        autoWidth: false

    });

});

</script>