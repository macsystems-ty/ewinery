<?php

$page_title = "Analytics Dashboard";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| TOTAL REVENUE
|--------------------------------------------------------------------------
*/

$totalRevenue = $pdo->query("
    SELECT COALESCE(SUM(total_amount),0)
    FROM orders
    WHERE payment_status = 'Paid'
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| TOTAL ORDERS
|--------------------------------------------------------------------------
*/

$totalOrders = $pdo->query("
    SELECT COUNT(*)
    FROM orders
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| TOTAL CUSTOMERS
|--------------------------------------------------------------------------
*/

$totalCustomers = $pdo->query("
    SELECT COUNT(*)
    FROM customers
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| TOTAL PRODUCTS
|--------------------------------------------------------------------------
*/

$totalProducts = $pdo->query("
    SELECT COUNT(*)
    FROM products
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| ORDER STATUSES
|--------------------------------------------------------------------------
*/

$pendingOrders = $pdo->query("
    SELECT COUNT(*)
    FROM orders
    WHERE order_status = 'Pending'
")->fetchColumn();

$completedOrders = $pdo->query("
    SELECT COUNT(*)
    FROM orders
    WHERE order_status = 'Delivered'
")->fetchColumn();

$cancelledOrders = $pdo->query("
    SELECT COUNT(*)
    FROM orders
    WHERE order_status = 'Cancelled'
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| INVENTORY STATS
|--------------------------------------------------------------------------
*/

$lowStock = $pdo->query("
    SELECT COUNT(*)
    FROM products
    WHERE quantity <= low_stock_alert
    AND quantity > 0
")->fetchColumn();

$outOfStock = $pdo->query("
    SELECT COUNT(*)
    FROM products
    WHERE quantity <= 0
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| MONTHLY REVENUE
|--------------------------------------------------------------------------
*/

$monthlyRevenueQuery = $pdo->query("
    SELECT

        MONTH(ordered_at) AS month,

        COALESCE(SUM(total_amount),0) AS revenue

    FROM orders

    WHERE YEAR(ordered_at) = YEAR(CURDATE())

    GROUP BY MONTH(ordered_at)

    ORDER BY MONTH(ordered_at)
");

$monthlyRevenueData = [];

while($row = $monthlyRevenueQuery->fetch()){

    $monthlyRevenueData[(int)$row['month']] =
        (float)$row['revenue'];

}

/*
|--------------------------------------------------------------------------
| MONTHLY ORDERS
|--------------------------------------------------------------------------
*/

$monthlyOrdersQuery = $pdo->query("
    SELECT

        MONTH(ordered_at) AS month,

        COUNT(*) AS total_orders

    FROM orders

    WHERE YEAR(ordered_at) = YEAR(CURDATE())

    GROUP BY MONTH(ordered_at)

    ORDER BY MONTH(ordered_at)
");

$monthlyOrdersData = [];

while($row = $monthlyOrdersQuery->fetch()){

    $monthlyOrdersData[(int)$row['month']] =
        (int)$row['total_orders'];

}

/*
|--------------------------------------------------------------------------
| MONTH LABELS
|--------------------------------------------------------------------------
*/

$months = [

    'Jan',
    'Feb',
    'Mar',
    'Apr',
    'May',
    'Jun',
    'Jul',
    'Aug',
    'Sep',
    'Oct',
    'Nov',
    'Dec'

];

$revenueChartData = [];
$orderChartData = [];

for($i = 1; $i <= 12; $i++){

    $revenueChartData[] =
        $monthlyRevenueData[$i] ?? 0;

    $orderChartData[] =
        $monthlyOrdersData[$i] ?? 0;

}

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <h3 class="mb-1">

                    Analytics Dashboard

                </h3>

                <p class="text-muted mb-0">

                    Ecommerce business intelligence overview

                </p>

            </div>

        </div>

        <!--================================*
                KPI CARDS
        *==================================-->

        <div class="row">

            <!-- REVENUE -->

            <div class="col-lg-3 col-md-6">

                <div class="card mb-4">

                    <div class="card-body">

                        <h6 class="text-muted">

                            Total Revenue

                        </h6>

                        <h3>

                            ₦<?php echo number_format($totalRevenue, 2); ?>

                        </h3>

                    </div>

                </div>

            </div>

            <!-- ORDERS -->

            <div class="col-lg-3 col-md-6">

                <div class="card mb-4">

                    <div class="card-body">

                        <h6 class="text-muted">

                            Total Orders

                        </h6>

                        <h3>

                            <?php echo number_format($totalOrders); ?>

                        </h3>

                    </div>

                </div>

            </div>

            <!-- CUSTOMERS -->

            <div class="col-lg-3 col-md-6">

                <div class="card mb-4">

                    <div class="card-body">

                        <h6 class="text-muted">

                            Customers

                        </h6>

                        <h3>

                            <?php echo number_format($totalCustomers); ?>

                        </h3>

                    </div>

                </div>

            </div>

            <!-- PRODUCTS -->

            <div class="col-lg-3 col-md-6">

                <div class="card mb-4">

                    <div class="card-body">

                        <h6 class="text-muted">

                            Products

                        </h6>

                        <h3>

                            <?php echo number_format($totalProducts); ?>

                        </h3>

                    </div>

                </div>

            </div>

        </div>

        <!--================================*
                ORDER + INVENTORY STATS
        *==================================-->

        <div class="row">

            <div class="col-lg-2 col-md-4">

                <div class="card mb-4">

                    <div class="card-body text-center">

                        <h3>

                            <?php echo $pendingOrders; ?>

                        </h3>

                        <p class="mb-0">

                            Pending

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-2 col-md-4">

                <div class="card mb-4">

                    <div class="card-body text-center">

                        <h3>

                            <?php echo $completedOrders; ?>

                        </h3>

                        <p class="mb-0">

                            Delivered

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-2 col-md-4">

                <div class="card mb-4">

                    <div class="card-body text-center">

                        <h3>

                            <?php echo $cancelledOrders; ?>

                        </h3>

                        <p class="mb-0">

                            Cancelled

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card mb-4">

                    <div class="card-body text-center">

                        <h3>

                            <?php echo $lowStock; ?>

                        </h3>

                        <p class="mb-0">

                            Low Stock

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card mb-4">

                    <div class="card-body text-center">

                        <h3>

                            <?php echo $outOfStock; ?>

                        </h3>

                        <p class="mb-0">

                            Out of Stock

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!--================================*
                CHARTS
        *==================================-->

        <div class="row">

            <!-- REVENUE CHART -->

            <div class="col-lg-6">

                <div class="card mb-4">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Monthly Revenue

                        </h4>

                        <canvas id="revenueChart"></canvas>

                    </div>

                </div>

            </div>

            <!-- ORDERS CHART -->

            <div class="col-lg-6">

                <div class="card mb-4">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Monthly Orders

                        </h4>

                        <canvas id="ordersChart"></canvas>

                    </div>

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
    | REVENUE CHART
    |--------------------------------------------------------------------------
    */

    new Chart(document.getElementById('revenueChart'), {

        type: 'line',

        data: {

            labels: <?php echo json_encode($months); ?>,

            datasets: [{

                label: 'Revenue',

                data: <?php echo json_encode($revenueChartData); ?>,

                borderWidth: 3,

                fill: false

            }]

        }

    });

    /*
    |--------------------------------------------------------------------------
    | ORDERS CHART
    |--------------------------------------------------------------------------
    */

    new Chart(document.getElementById('ordersChart'), {

        type: 'bar',

        data: {

            labels: <?php echo json_encode($months); ?>,

            datasets: [{

                label: 'Orders',

                data: <?php echo json_encode($orderChartData); ?>,

                borderWidth: 1

            }]

        }

    });

});

</script>

<?php include "inc/scripts.php"; ?>