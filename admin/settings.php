<?php

$page_title = "System Settings";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH SETTINGS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT *
    FROM settings
    LIMIT 1
");

$settings = $stmt->fetch();

/*
|--------------------------------------------------------------------------
| CREATE DEFAULT SETTINGS ROW
|--------------------------------------------------------------------------
*/

if(!$settings){

    $pdo->exec("
        INSERT INTO settings (site_name)
        VALUES ('Ewinery')
    ");

    $stmt = $pdo->query("
        SELECT *
        FROM settings
        LIMIT 1
    ");

    $settings = $stmt->fetch();

}

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <h3 class="mb-1">

                    System Settings

                </h3>

                <p class="text-muted mb-0">

                    Configure ecommerce platform settings

                </p>

            </div>

        </div>

        <form action="update-settings"
              method="POST"
              enctype="multipart/form-data">

            <div class="row">

                <!--================================*
                        LEFT SIDE
                *==================================-->

                <div class="col-lg-6">

                    <!-- STORE SETTINGS -->

                    <div class="card mb-4">

                        <div class="card-body">

                            <h4 class="header-title mb-4">

                                Store Settings

                            </h4>

                            <!-- SITE NAME -->

                            <div class="form-group">

                                <label>
                                    Site Name
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="site_name"
                                       value="<?php echo e($settings['site_name']); ?>">

                            </div>

                            <!-- EMAIL -->

                            <div class="form-group">

                                <label>
                                    Site Email
                                </label>

                                <input type="email"
                                       class="form-control"
                                       name="site_email"
                                       value="<?php echo e($settings['site_email']); ?>">

                            </div>

                            <!-- PHONE -->

                            <div class="form-group">

                                <label>
                                    Site Phone
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="site_phone"
                                       value="<?php echo e($settings['site_phone']); ?>">

                            </div>

                            <!-- CURRENCY -->

                            <div class="form-group">

                                <label>
                                    Currency
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="currency"
                                       value="<?php echo e($settings['currency']); ?>">

                            </div>

                        </div>

                    </div>

                    <!-- BRANDING -->

                    <div class="card mb-4">

                        <div class="card-body">

                            <h4 class="header-title mb-4">

                                Branding

                            </h4>

                            <!-- OLD LOGO -->

                            <input type="hidden"
                                   name="old_logo"
                                   value="<?php echo $settings['site_logo']; ?>">

                            <!-- LOGO -->

                            <div class="form-group">

                                <label>
                                    Site Logo
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="site_logo"
                                       id="logoInput">

                            </div>

                            <!-- PREVIEW -->

                            <div class="text-center mt-4">

                                <?php if(!empty($settings['site_logo'])): ?>

                                    <img src="uploads/settings/<?php echo $settings['site_logo']; ?>"
                                         id="logoPreview"
                                         width="180"
                                         style="max-height:120px;object-fit:contain;">

                                <?php else: ?>

                                    <img src="images/no-image.png"
                                         id="logoPreview"
                                         width="180"
                                         style="max-height:120px;object-fit:contain;">

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </div>

                <!--================================*
                        RIGHT SIDE
                *==================================-->

                <div class="col-lg-6">

                    <!-- PAYMENT SETTINGS -->

                    <div class="card mb-4">

                        <div class="card-body">

                            <h4 class="header-title mb-4">

                                Payment Gateways

                            </h4>

                            <!-- PAYSTACK -->

                            <div class="form-group">

                                <label>
                                    Paystack Public Key
                                </label>

                                <textarea class="form-control"
                                          rows="2"
                                          name="paystack_public_key"><?php echo e($settings['paystack_public_key']); ?></textarea>

                            </div>

                            <div class="form-group">

                                <label>
                                    Paystack Secret Key
                                </label>

                                <textarea class="form-control"
                                          rows="2"
                                          name="paystack_secret_key"><?php echo e($settings['paystack_secret_key']); ?></textarea>

                            </div>

                            <!-- FLUTTERWAVE -->

                            <div class="form-group">

                                <label>
                                    Flutterwave Public Key
                                </label>

                                <textarea class="form-control"
                                          rows="2"
                                          name="flutterwave_public_key"><?php echo e($settings['flutterwave_public_key']); ?></textarea>

                            </div>

                            <div class="form-group">

                                <label>
                                    Flutterwave Secret Key
                                </label>

                                <textarea class="form-control"
                                          rows="2"
                                          name="flutterwave_secret_key"><?php echo e($settings['flutterwave_secret_key']); ?></textarea>

                            </div>

                        </div>

                    </div>

                    <!-- SEO -->

                    <div class="card mb-4">

                        <div class="card-body">

                            <h4 class="header-title mb-4">

                                SEO Settings

                            </h4>

                            <!-- META TITLE -->

                            <div class="form-group">

                                <label>
                                    Meta Title
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="seo_meta_title"
                                       value="<?php echo e($settings['seo_meta_title']); ?>">

                            </div>

                            <!-- META KEYWORDS -->

                            <div class="form-group">

                                <label>
                                    Meta Keywords
                                </label>

                                <textarea class="form-control"
                                          rows="3"
                                          name="seo_meta_keywords"><?php echo e($settings['seo_meta_keywords']); ?></textarea>

                            </div>

                            <!-- META DESCRIPTION -->

                            <div class="form-group">

                                <label>
                                    Meta Description
                                </label>

                                <textarea class="form-control"
                                          rows="4"
                                          name="seo_meta_description"><?php echo e($settings['seo_meta_description']); ?></textarea>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- BUTTON -->

            <button type="submit"
                    class="btn btn-primary btn-lg">

                Save Settings

            </button>

        </form>

    </div>

</div>

<?php include "inc/footer.php"; ?>

<script>

$(document).ready(function(){

    /*
    |--------------------------------------------------------------------------
    | LOGO PREVIEW
    |--------------------------------------------------------------------------
    */

    $('#logoInput').change(function(){

        let reader = new FileReader();

        reader.onload = function(e){

            $('#logoPreview').attr('src', e.target.result);

        }

        reader.readAsDataURL(this.files[0]);

    });

});

</script>

<?php include "inc/scripts.php"; ?>