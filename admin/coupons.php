<?php

$page_title = "Coupons Management";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH COUPONS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT *
    FROM coupons
    ORDER BY id DESC
");

$coupons = $stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">
                            Coupons Management
                        </h3>

                        <p class="text-muted mb-0">
                            Create and manage discount coupons
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <div class="row">

            <!--================================*
                    CREATE COUPON
            *==================================-->

            <div class="col-lg-4">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Create Coupon

                        </h4>

                        <form action="create-coupon"
                              method="POST">

                            <!-- COUPON CODE -->

                            <div class="form-group">

                                <label>
                                    Coupon Code
                                </label>

                                <div class="input-group">

                                    <input type="text"
                                           class="form-control"
                                           name="coupon_code"
                                           id="coupon_code"
                                           required>

                                    <div class="input-group-append">

                                        <button type="button"
                                                class="btn btn-dark"
                                                id="generateCoupon">

                                            Generate

                                        </button>

                                    </div>

                                </div>

                            </div>

                            <!-- DISCOUNT TYPE -->

                            <div class="form-group">

                                <label>
                                    Discount Type
                                </label>

                                <select class="form-control"
                                        name="discount_type"
                                        required>

                                    <option value="Percentage">

                                        Percentage

                                    </option>

                                    <option value="Fixed">

                                        Fixed Amount

                                    </option>

                                </select>

                            </div>

                            <!-- DISCOUNT VALUE -->

                            <div class="form-group">

                                <label>
                                    Discount Value
                                </label>

                                <input type="number"
                                       step="0.01"
                                       class="form-control"
                                       name="discount_value"
                                       required>

                            </div>

                            <!-- MINIMUM ORDER -->

                            <div class="form-group">

                                <label>
                                    Minimum Order
                                </label>

                                <input type="number"
                                       step="0.01"
                                       class="form-control"
                                       name="minimum_order"
                                       value="0">

                            </div>

                            <!-- USAGE LIMIT -->

                            <div class="form-group">

                                <label>
                                    Usage Limit
                                </label>

                                <input type="number"
                                       class="form-control"
                                       name="usage_limit"
                                       value="0">

                            </div>

                            <!-- START DATE -->

                            <div class="form-group">

                                <label>
                                    Start Date
                                </label>

                                <input type="date"
                                       class="form-control"
                                       name="start_date">

                            </div>

                            <!-- EXPIRY DATE -->

                            <div class="form-group">

                                <label>
                                    Expiry Date
                                </label>

                                <input type="date"
                                       class="form-control"
                                       name="expiry_date">

                            </div>

                            <!-- STATUS -->

                            <div class="form-group">

                                <label>
                                    Status
                                </label>

                                <select class="form-control"
                                        name="status">

                                    <option value="Active">

                                        Active

                                    </option>

                                    <option value="Inactive">

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <!-- BUTTON -->

                            <button type="submit"
                                    class="btn btn-primary btn-block">

                                Create Coupon

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <!--================================*
                    COUPONS TABLE
            *==================================-->

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Coupons List

                        </h4>

                        <div class="table-responsive">

                            <table class="table table-hover"
                                   id="couponsTable">

                                <thead>

                                    <tr>

                                        <th>Coupon</th>
                                        <th>Discount</th>
                                        <th>Usage</th>
                                        <th>Expiry</th>
                                        <th>Status</th>
                                        <th>Actions</th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php foreach($coupons as $coupon): ?>

                                    <tr>

                                        <!-- CODE -->

                                        <td>

                                            <strong>

                                                <?php echo e($coupon['coupon_code']); ?>

                                            </strong>

                                        </td>

                                        <!-- DISCOUNT -->

                                        <td>

                                            <?php if($coupon['discount_type'] == 'Percentage'): ?>

                                                <?php echo $coupon['discount_value']; ?>%

                                            <?php else: ?>

                                                ₦<?php echo number_format($coupon['discount_value'], 2); ?>

                                            <?php endif; ?>

                                        </td>

                                        <!-- USAGE -->

                                        <td>

                                            <?php echo $coupon['used_count']; ?>

                                            /

                                            <?php echo $coupon['usage_limit']; ?>

                                        </td>

                                        <!-- EXPIRY -->

                                        <td>

                                            <?php echo !empty($coupon['expiry_date'])
                                                ? date('d M Y', strtotime($coupon['expiry_date']))
                                                : 'N/A'; ?>

                                        </td>

                                        <!-- STATUS -->

                                        <td>

                                            <?php if($coupon['status'] == 'Active'): ?>

                                                <span class="badge badge-success">

                                                    Active

                                                </span>

                                            <?php else: ?>

                                                <span class="badge badge-danger">

                                                    Inactive

                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <!-- ACTIONS -->

                                        <td>

                                            <a href="edit-coupon?id=<?php echo $coupon['id']; ?>"
                                               class="btn btn-sm btn-info">

                                                Edit

                                            </a>

                                            <a href="delete-coupon?id=<?php echo $coupon['id']; ?>"
                                               class="btn btn-sm btn-danger delete-coupon">

                                                Delete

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

    $('#couponsTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        autoWidth: false

    });

    /*
    |--------------------------------------------------------------------------
    | GENERATE COUPON
    |--------------------------------------------------------------------------
    */

    $('#generateCoupon').click(function(){

        let randomCode =
            'EWINERY-' +
            Math.random().toString(36).substring(2, 8).toUpperCase();

        $('#coupon_code').val(randomCode);

    });

    /*
    |--------------------------------------------------------------------------
    | DELETE COUPON
    |--------------------------------------------------------------------------
    */

    $('.delete-coupon').click(function(e){

        e.preventDefault();

        let deleteUrl = $(this).attr('href');

        Swal.fire({

            title: 'Delete Coupon?',

            text: 'This coupon will be deleted permanently.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d33',

            confirmButtonText: 'Delete'

        }).then((result) => {

            if(result.isConfirmed){

                window.location.href = deleteUrl;

            }

        });

    });

});

</script>