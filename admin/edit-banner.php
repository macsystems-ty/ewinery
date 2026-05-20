<?php

$page_title = "Edit Banner";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| BANNER ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid banner.";

    header("Location: banners");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH BANNER
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM banners
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$banner = $stmt->fetch();

if(!$banner){

    $_SESSION['error'] = "Banner not found.";

    header("Location: banners");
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

                            Edit Banner

                        </h3>

                        <p class="text-muted mb-0">

                            Update banner information

                        </p>

                    </div>

                    <a href="banners"
                       class="btn btn-dark">

                        Back to Banners

                    </a>

                </div>

            </div>

        </div>

        <div class="row">

            <div class="col-lg-7">

                <div class="card">

                    <div class="card-body">

                        <form action="update-banner"
                              method="POST"
                              enctype="multipart/form-data">

                            <!-- ID -->

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $banner['id']; ?>">

                            <!-- OLD IMAGE -->

                            <input type="hidden"
                                   name="old_image"
                                   value="<?php echo $banner['banner_image']; ?>">

                            <!-- TITLE -->

                            <div class="form-group">

                                <label>
                                    Banner Title
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="banner_title"
                                       value="<?php echo e($banner['banner_title']); ?>"
                                       required>

                            </div>

                            <!-- SUBTITLE -->

                            <div class="form-group">

                                <label>
                                    Subtitle
                                </label>

                                <textarea class="form-control"
                                          rows="4"
                                          name="subtitle"><?php echo e($banner['subtitle']); ?></textarea>

                            </div>

                            <!-- BUTTON TEXT -->

                            <div class="form-group">

                                <label>
                                    Button Text
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="button_text"
                                       value="<?php echo e($banner['button_text']); ?>">

                            </div>

                            <!-- LINK -->

                            <div class="form-group">

                                <label>
                                    Banner Link
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="banner_link"
                                       value="<?php echo e($banner['banner_link']); ?>">

                            </div>

                            <!-- POSITION -->

                            <div class="form-group">

                                <label>
                                    Banner Position
                                </label>

                                <select class="form-control"
                                        name="banner_position">

                                    <option value="Homepage Slider"

                                        <?php if($banner['banner_position'] == 'Homepage Slider') echo 'selected'; ?>>

                                        Homepage Slider

                                    </option>

                                    <option value="Homepage Banner"

                                        <?php if($banner['banner_position'] == 'Homepage Banner') echo 'selected'; ?>>

                                        Homepage Banner

                                    </option>

                                    <option value="Sidebar Banner"

                                        <?php if($banner['banner_position'] == 'Sidebar Banner') echo 'selected'; ?>>

                                        Sidebar Banner

                                    </option>

                                </select>

                            </div>

                            <!-- SORT ORDER -->

                            <div class="form-group">

                                <label>
                                    Sort Order
                                </label>

                                <input type="number"
                                       class="form-control"
                                       name="sort_order"
                                       value="<?php echo $banner['sort_order']; ?>">

                            </div>

                            <!-- STATUS -->

                            <div class="form-group">

                                <label>
                                    Status
                                </label>

                                <select class="form-control"
                                        name="status">

                                    <option value="Active"

                                        <?php if($banner['status'] == 'Active') echo 'selected'; ?>>

                                        Active

                                    </option>

                                    <option value="Inactive"

                                        <?php if($banner['status'] == 'Inactive') echo 'selected'; ?>>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <!-- IMAGE -->

                            <div class="form-group">

                                <label>
                                    Replace Banner Image
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="banner_image"
                                       id="bannerImageInput">

                            </div>

                            <!-- BUTTON -->

                            <button type="submit"
                                    class="btn btn-primary btn-block">

                                Update Banner

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <!-- IMAGE PREVIEW -->

            <div class="col-lg-5">

                <div class="card">

                    <div class="card-body text-center">

                        <h4 class="header-title mb-4">

                            Banner Preview

                        </h4>

                        <img src="uploads/banners/<?php echo $banner['banner_image']; ?>"
                             id="bannerPreview"
                             width="100%"
                             height="300"
                             style="
                                object-fit:cover;
                                border-radius:12px;
                             ">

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
    | IMAGE PREVIEW
    |--------------------------------------------------------------------------
    */

    $('#bannerImageInput').change(function(){

        let reader = new FileReader();

        reader.onload = function(e){

            $('#bannerPreview').attr('src', e.target.result);

        }

        reader.readAsDataURL(this.files[0]);

    });

});

</script>

<?php include "inc/scripts.php"; ?>