<?php

$page_title = "Edit Coupon";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| COUPON ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid coupon.";

    header("Location: coupons");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH COUPON
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM coupons
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$coupon = $stmt->fetch();

if(!$coupon){

    $_SESSION['error'] = "Coupon not found.";

    header("Location: coupons");
    exit;

}

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">

                            Edit Coupon

                        </h3>

                        <p class="text-muted mb-0">

                            Update coupon information

                        </p>

                    </div>

                    <a href="coupons"
                       class="btn btn-dark">

                        Back to Coupons

                    </a>

                </div>

            </div>

        </div>

        <div class="row">

            <div class="col-lg-6">

                <div class="card">

                    <div class="card-body">

                        <form action="update-coupon"
                              method="POST">

                            <!-- ID -->

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $coupon['id']; ?>">

                            <!-- COUPON CODE -->

                            <div class="form-group">

                                <label>
                                    Coupon Code
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="coupon_code"
                                       value="<?php echo e($coupon['coupon_code']); ?>"
                                       required>

                            </div>

                            <!-- DISCOUNT TYPE -->

                            <div class="form-group">

                                <label>
                                    Discount Type
                                </label>

                                <select class="form-control"
                                        name="discount_type">

                                    <option value="Percentage"

                                        <?php if($coupon['discount_type'] == 'Percentage') echo 'selected'; ?>>

                                        Percentage

                                    </option>

                                    <option value="Fixed"

                                        <?php if($coupon['discount_type'] == 'Fixed') echo 'selected'; ?>>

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
                                       value="<?php echo $coupon['discount_value']; ?>"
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
                                       value="<?php echo $coupon['minimum_order']; ?>">

                            </div>

                            <!-- USAGE LIMIT -->

                            <div class="form-group">

                                <label>
                                    Usage Limit
                                </label>

                                <input type="number"
                                       class="form-control"
                                       name="usage_limit"
                                       value="<?php echo $coupon['usage_limit']; ?>">

                            </div>

                            <!-- START DATE -->

                            <div class="form-group">

                                <label>
                                    Start Date
                                </label>

                                <input type="date"
                                       class="form-control"
                                       name="start_date"
                                       value="<?php echo $coupon['start_date']; ?>">

                            </div>

                            <!-- EXPIRY DATE -->

                            <div class="form-group">

                                <label>
                                    Expiry Date
                                </label>

                                <input type="date"
                                       class="form-control"
                                       name="expiry_date"
                                       value="<?php echo $coupon['expiry_date']; ?>">

                            </div>

                            <!-- STATUS -->

                            <div class="form-group">

                                <label>
                                    Status
                                </label>

                                <select class="form-control"
                                        name="status">

                                    <option value="Active"

                                        <?php if($coupon['status'] == 'Active') echo 'selected'; ?>>

                                        Active

                                    </option>

                                    <option value="Inactive"

                                        <?php if($coupon['status'] == 'Inactive') echo 'selected'; ?>>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <!-- BUTTON -->

                            <button type="submit"
                                    class="btn btn-primary btn-block">

                                Update Coupon

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "inc/footer.php"; ?>