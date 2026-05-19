<?php

$page_title = "Edit Brand";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| VALIDATE ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid brand.";

    header("Location: brands");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH BRAND
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM brands
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$brand = $stmt->fetch();

if(!$brand){

    $_SESSION['error'] = "Brand not found.";

    header("Location: brands");
    exit;

}

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE TITLE -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <h3 class="mb-1">
                            Edit Brand
                        </h3>

                        <p class="text-muted mb-0">
                            Update brand information
                        </p>

                    </div>

                    <a href="brands"
                       class="btn btn-dark">

                        Back to Brands

                    </a>

                </div>

            </div>

        </div>

        <!-- ALERTS -->

        <?php if(isset($_SESSION['error'])): ?>

            <div class="alert alert-danger">

                <?php echo $_SESSION['error']; ?>

            </div>

            <?php unset($_SESSION['error']); ?>

        <?php endif; ?>

        <!-- FORM -->

        <div class="row">

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">
                            Brand Details
                        </h4>

                        <form action="update-brand"
                              method="POST"
                              enctype="multipart/form-data">

                            <!-- ID -->

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $brand['id']; ?>">

                            <!-- NAME -->

                            <div class="form-group">

                                <label>
                                    Brand Name
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="brand_name"
                                       id="brand_name"
                                       value="<?php echo e($brand['brand_name']); ?>"
                                       required>

                            </div>

                            <!-- SLUG -->

                            <div class="form-group">

                                <label>
                                    Brand Slug
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="brand_slug"
                                       id="brand_slug"
                                       value="<?php echo e($brand['brand_slug']); ?>"
                                       required>

                            </div>

                            <!-- DESCRIPTION -->

                            <div class="form-group">

                                <label>
                                    Description
                                </label>

                                <textarea class="form-control"
                                          rows="6"
                                          name="description"><?php echo e($brand['description']); ?></textarea>

                            </div>

                            <!-- STATUS -->

                            <div class="form-group">

                                <label>
                                    Status
                                </label>

                                <select class="form-control"
                                        name="status">

                                    <option value="Active"
                                        <?php if($brand['status'] == 'Active') echo 'selected'; ?>>

                                        Active

                                    </option>

                                    <option value="Inactive"
                                        <?php if($brand['status'] == 'Inactive') echo 'selected'; ?>>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <!-- IMAGE -->

                            <div class="form-group">

                                <label>
                                    Replace Brand Image
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="brand_logo"
                                       id="imageInput">

                            </div>

                            <!-- IMAGE PREVIEW -->

                            <div class="mb-4">

                                <?php if(!empty($brand['brand_logo'])): ?>

                                    <img src="uploads/brands/<?php echo $brand['brand_logo']; ?>"
                                         id="previewImage"
                                         style="
                                            width:120px;
                                            height:120px;
                                            object-fit:cover;
                                            border-radius:12px;
                                         ">

                                <?php else: ?>

                                    <img src="../images/no-image.jpg"
                                         id="previewImage"
                                         style="
                                            width:120px;
                                            height:120px;
                                            object-fit:cover;
                                            border-radius:12px;
                                         ">

                                <?php endif; ?>

                            </div>

                            <!-- BUTTON -->

                            <button type="submit"
                                    class="btn btn-primary">

                                Update Brand

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- IMAGE PREVIEW -->
<script>

$(document).ready(function(){

    /*
    |--------------------------------------------------------------------------
    | IMAGE PREVIEW
    |--------------------------------------------------------------------------
    */

    $('#imageInput').change(function(e){

        let reader = new FileReader();

        reader.onload = function(e){

            $('#previewImage').attr('src', e.target.result);

        }

        reader.readAsDataURL(this.files[0]);

    });

});

</script>
<script>

$(document).ready(function(){

    /*
    |--------------------------------------------------------------------------
    | AUTO SLUG GENERATOR
    |--------------------------------------------------------------------------
    */

    $('#brand_name').on('keyup', function(){

        let slug = $(this).val()
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/--+/g, '-');

        $('#brand_slug').val(slug);

    });

});

</script>
<?php include "inc/footer.php"; ?>