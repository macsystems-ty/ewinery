<?php

$page_title = "Customer Profile";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| CUSTOMER ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid customer.";

    header("Location: customers");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH CUSTOMER
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM customers
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$customer = $stmt->fetch();

if(!$customer){

    $_SESSION['error'] = "Customer not found.";

    header("Location: customers");
    exit;

}

/*
|--------------------------------------------------------------------------
| CUSTOMER ANALYTICS
|--------------------------------------------------------------------------
*/

$analytics = $pdo->prepare("
    SELECT

        COUNT(id) AS total_orders,

        COALESCE(SUM(total_amount),0) AS total_spent,

        COALESCE(AVG(total_amount),0) AS avg_order

    FROM orders

    WHERE customer_id = :customer_id
");

$analytics->execute([
    ':customer_id' => $id
]);

$stats = $analytics->fetch();

/*
|--------------------------------------------------------------------------
| FETCH ORDERS
|--------------------------------------------------------------------------
*/

$orders_stmt = $pdo->prepare("
    SELECT *
    FROM orders
    WHERE customer_id = :customer_id
    ORDER BY id DESC
");

$orders_stmt->execute([
    ':customer_id' => $id
]);

$orders = $orders_stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">
                            Customer Profile
                        </h3>

                        <p class="text-muted mb-0">
                            Customer details & order history
                        </p>

                    </div>

                    <a href="customers"
                       class="btn btn-dark">

                        Back to Customers

                    </a>

                </div>

            </div>

        </div>

        <div class="row">

            <!--================================*
                    CUSTOMER PROFILE
            *==================================-->

            <div class="col-lg-4">

                <div class="card mb-4">

                    <div class="card-body text-center">

                        <!-- PROFILE IMAGE -->

                        <?php if(!empty($customer['profile_image'])): ?>

                            <img src="../uploads/customers/<?php echo $customer['profile_image']; ?>"
                                 width="120"
                                 height="120"
                                 style="
                                    object-fit:cover;
                                    border-radius:50%;
                                 ">

                        <?php else: ?>

                            <img src="images/user.png"
                                 width="120"
                                 height="120"
                                 style="
                                    object-fit:cover;
                                    border-radius:50%;
                                 ">

                        <?php endif; ?>

                        <h4 class="mt-3">

                            <?php echo e($customer['fullname']); ?>

                        </h4>

                        <p class="text-muted">

                            <?php echo e($customer['email']); ?>

                        </p>

                        <!-- STATUS -->

                        <p>

                            <?php if($customer['account_status'] == 'Active'): ?>

                                <span class="badge badge-success">

                                    Active

                                </span>

                            <?php else: ?>

                                <span class="badge badge-danger">

                                    Suspended

                                </span>

                            <?php endif; ?>

                        </p>

                    </div>

                </div>

                <!-- CUSTOMER DETAILS -->

                <div class="card mb-4">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Customer Information

                        </h4>

                        <p>

                            <strong>Phone:</strong><br>

                            <?php echo e($customer['phone']); ?>

                        </p>

                        <p>

                            <strong>Gender:</strong><br>

                            <?php echo e($customer['gender']); ?>

                        </p>

                        <p>

                            <strong>Country:</strong><br>

                            <?php echo e($customer['country']); ?>

                        </p>

                        <p>

                            <strong>State:</strong><br>

                            <?php echo e($customer['state']); ?>

                        </p>

                        <p>

                            <strong>City:</strong><br>

                            <?php echo e($customer['city']); ?>

                        </p>

                        <p>

                            <strong>Address:</strong><br>

                            <?php echo nl2br(e($customer['address'])); ?>

                        </p>

                        <p>

                            <strong>Last Login:</strong><br>

                            <?php echo !empty($customer['last_login'])
                                ? date('d M Y h:i A', strtotime($customer['last_login']))
                                : 'Never'; ?>

                        </p>

                    </div>

                </div>

            </div>

            <!--================================*
                    ANALYTICS + ORDERS
            *==================================-->

            <div class="col-lg-8">

                <!-- ANALYTICS -->

                <div class="row mb-4">

                    <div class="col-md-4">

                        <div class="card">

                            <div class="card-body text-center">

                                <h2>

                                    <?php echo $stats['total_orders']; ?>

                                </h2>

                                <p class="mb-0">

                                    Total Orders

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card">

                            <div class="card-body text-center">

                                <h2>

                                    ₦<?php echo number_format($stats['total_spent'], 2); ?>

                                </h2>

                                <p class="mb-0">

                                    Total Spent

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card">

                            <div class="card-body text-center">

                                <h2>

                                    ₦<?php echo number_format($stats['avg_order'], 2); ?>

                                </h2>

                                <p class="mb-0">

                                    Avg Order

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ORDER HISTORY -->

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Order History

                        </h4>

                        <div class="table-responsive">

                            <table class="table table-hover"
                                   id="customerOrdersTable">

                                <thead>

                                    <tr>

                                        <th>Order No.</th>
                                        <th>Total</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php foreach($orders as $order): ?>

                                    <tr>

                                        <td>

                                            <?php echo e($order['order_number']); ?>

                                        </td>

                                        <td>

                                            ₦<?php echo number_format($order['total_amount'], 2); ?>

                                        </td>

                                        <td>

                                            <?php echo e($order['payment_status']); ?>

                                        </td>

                                        <td>

                                            <?php echo e($order['order_status']); ?>

                                        </td>

                                        <td>

                                            <?php echo date('d M Y', strtotime($order['ordered_at'])); ?>

                                        </td>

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
<!-- ACCOUNT MANAGEMENT -->

<div class="card">

    <div class="card-body">

        <h4 class="header-title mb-4">

            Account Management

        </h4>

        <form action="update-customer-status"
              method="POST">

            <!-- CUSTOMER ID -->

            <input type="hidden"
                   name="customer_id"
                   value="<?php echo $customer['id']; ?>">

            <!-- ACCOUNT STATUS -->

            <div class="form-group">

                <label>
                    Account Status
                </label>

                <select class="form-control"
                        name="account_status">

                    <option value="Active"

                        <?php if($customer['account_status'] == 'Active') echo 'selected'; ?>>

                        Active

                    </option>

                    <option value="Suspended"

                        <?php if($customer['account_status'] == 'Suspended') echo 'selected'; ?>>

                        Suspended

                    </option>

                </select>

            </div>

            <!-- EMAIL VERIFIED -->

            <div class="form-group">

                <label>
                    Email Verification
                </label>

                <select class="form-control"
                        name="email_verified">

                    <option value="1"

                        <?php if($customer['email_verified'] == 1) echo 'selected'; ?>>

                        Verified

                    </option>

                    <option value="0"

                        <?php if($customer['email_verified'] == 0) echo 'selected'; ?>>

                        Pending

                    </option>

                </select>

            </div>

            <!-- SMS VERIFIED -->

            <div class="form-group">

                <label>
                    SMS Verification
                </label>

                <select class="form-control"
                        name="sms_verified">

                    <option value="1"

                        <?php if($customer['sms_verified'] == 1) echo 'selected'; ?>>

                        Verified

                    </option>

                    <option value="0"

                        <?php if($customer['sms_verified'] == 0) echo 'selected'; ?>>

                        Pending

                    </option>

                </select>

            </div>

            <!-- BUTTON -->

            <button type="submit"
                    class="btn btn-primary btn-block">

                Update Customer

            </button>

        </form>

    </div>

</div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "inc/footer.php"; ?>

<script>

$(document).ready(function(){

    $('#customerOrdersTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        autoWidth: false

    });

});

</script>