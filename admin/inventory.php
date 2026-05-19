<?php

$page_title = "Inventory Management";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH PRODUCTS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT
        products.*,
        categories.category_name

    FROM products

    LEFT JOIN categories
        ON categories.id = products.category_id

    ORDER BY products.quantity ASC
");

$products = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| FETCH INVENTORY LOGS
|--------------------------------------------------------------------------
*/

$logs_stmt = $pdo->query("
    SELECT
        inventory_logs.*,
        products.product_name,
        products.product_image,
        products.sku

    FROM inventory_logs

    LEFT JOIN products
        ON products.id = inventory_logs.product_id

    ORDER BY inventory_logs.id DESC

    LIMIT 20
");

$logs = $logs_stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">
                            Inventory Management
                        </h3>

                        <p class="text-muted mb-0">
                            Monitor and adjust stock levels
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- LOW STOCK ALERT -->

        <div class="row mb-4">

            <?php

            $low_stock_count = 0;

            foreach($products as $product){

                if($product['quantity'] <= $product['low_stock_alert']){

                    $low_stock_count++;

                }

            }

            ?>

            <div class="col-lg-3">

                <div class="card">

                    <div class="card-body text-center">

                        <h2 class="text-danger">

                            <?php echo $low_stock_count; ?>

                        </h2>

                        <p class="mb-0">
                            Low Stock Products
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <div class="row">

            <!--================================*
                    INVENTORY TABLE
            *==================================-->

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">
                            Product Inventory
                        </h4>

                        <div class="table-responsive">

                            <table class="table table-hover"
                                   id="inventoryTable">

                                <thead>

                                    <tr>

                                        <th>Image</th>
                                        <th>Product</th>
                                        <th>SKU</th>
                                        <th>Category</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Actions</th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php foreach($products as $product): ?>

                                    <tr>

                                        <!-- IMAGE -->

                                        <td>

                                            <?php if(!empty($product['product_image'])): ?>

                                                <img src="uploads/products/<?php echo $product['product_image']; ?>"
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

                                            <?php echo e($product['product_name']); ?>

                                        </td>

                                        <!-- SKU -->

                                        <td>

                                            <?php echo e($product['sku']); ?>

                                        </td>

                                        <!-- CATEGORY -->

                                        <td>

                                            <?php echo e($product['category_name']); ?>

                                        </td>

                                        <!-- STOCK -->

                                        <td>

                                            <?php echo $product['quantity']; ?>

                                        </td>

                                        <!-- STATUS -->

                                        <td>

                                            <?php if($product['quantity'] <= $product['low_stock_alert']): ?>

                                                <span class="badge badge-danger">

                                                    Low Stock

                                                </span>

                                            <?php else: ?>

                                                <span class="badge badge-success">

                                                    In Stock

                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <!-- ACTION -->

                                        <td>

                                            <button class="btn btn-primary btn-sm adjust-stock-btn"

                                                    data-id="<?php echo $product['id']; ?>"

                                                    data-name="<?php echo e($product['product_name']); ?>"

                                                    data-quantity="<?php echo $product['quantity']; ?>">

                                                Adjust Stock

                                            </button>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

            <!--================================*
                    INVENTORY LOGS
            *==================================-->

            <div class="col-lg-4">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">
                            Recent Inventory Logs
                        </h4>

                        <div style="max-height:700px; overflow-y:auto;">

                            <?php foreach($logs as $log): ?>

                                <div class="border rounded p-3 mb-3">

                                    <div class="d-flex align-items-center">

                                        <div class="mr-3">

                                            <?php if(!empty($log['product_image'])): ?>

                                                <img src="uploads/products/<?php echo $log['product_image']; ?>"
                                                     width="50"
                                                     height="50"
                                                     style="object-fit:cover;border-radius:8px;">

                                            <?php endif; ?>

                                        </div>

                                        <div>

                                            <strong>

                                                <?php echo e($log['product_name']); ?>

                                            </strong>

                                            <br>

                                            <small class="text-muted">

                                                SKU:
                                                <?php echo e($log['sku']); ?>

                                            </small>

                                        </div>

                                    </div>

                                    <hr>

                                    <p class="mb-1">

                                        Before:
                                        <strong>
                                            <?php echo $log['quantity_before']; ?>
                                        </strong>

                                    </p>

                                    <p class="mb-1">

                                        Changed:
                                        <strong>

                                            <?php echo $log['quantity_changed']; ?>

                                        </strong>

                                    </p>

                                    <p class="mb-1">

                                        After:
                                        <strong>

                                            <?php echo $log['quantity_after']; ?>

                                        </strong>

                                    </p>

                                    <p class="mb-1">

                                        Type:
                                        <span class="badge badge-info">

                                            <?php echo e($log['action_type']); ?>

                                        </span>

                                    </p>

                                    <small class="text-muted">

                                        <?php echo date('d M Y h:i A', strtotime($log['created_at'])); ?>

                                    </small>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!--================================*
        ADJUST STOCK MODAL
*==================================-->

<div class="modal fade"
     id="adjustStockModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="adjust-stock"
                  method="POST">

                <div class="modal-header">

                    <h5 class="modal-title">

                        Adjust Inventory

                    </h5>

                    <button type="button"
                            class="close"
                            data-dismiss="modal">

                        &times;

                    </button>

                </div>

                <div class="modal-body">

                    <!-- PRODUCT ID -->

                    <input type="hidden"
                           name="product_id"
                           id="product_id">

                    <!-- PRODUCT -->

                    <div class="form-group">

                        <label>
                            Product
                        </label>

                        <input type="text"
                               class="form-control"
                               id="product_name"
                               readonly>

                    </div>

                    <!-- CURRENT STOCK -->

                    <div class="form-group">

                        <label>
                            Current Stock
                        </label>

                        <input type="text"
                               class="form-control"
                               id="current_stock"
                               readonly>

                    </div>

                    <!-- ADJUSTMENT -->

                    <div class="form-group">

                        <label>
                            Stock Adjustment
                        </label>

                        <input type="number"
                               class="form-control"
                               name="adjustment"
                               required>

                        <small class="text-muted">

                            Use positive or negative numbers.

                        </small>

                    </div>

                    <!-- NOTE -->

                    <div class="form-group">

                        <label>
                            Note
                        </label>

                        <textarea class="form-control"
                                  rows="3"
                                  name="note"></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                            class="btn btn-primary">

                        Update Stock

                    </button>

                </div>

            </form>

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

    $('#inventoryTable').DataTable({

        responsive: true,
        pageLength: 10,
        ordering: true,
        autoWidth: false

    });

    /*
    |--------------------------------------------------------------------------
    | ADJUST STOCK MODAL
    |--------------------------------------------------------------------------
    */

    $('.adjust-stock-btn').click(function(){

        $('#product_id').val($(this).data('id'));

        $('#product_name').val($(this).data('name'));

        $('#current_stock').val($(this).data('quantity'));

        $('#adjustStockModal').modal('show');

    });

});

</script>