<?php

$page_title = "Edit Category";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| VALIDATE ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid category.";

    header("Location: categories");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH CATEGORY
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM categories
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$category = $stmt->fetch();

if(!$category){

    $_SESSION['error'] = "Category not found.";

    header("Location: categories");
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
                            Edit Category
                        </h3>

                        <p class="text-muted mb-0">
                            Update category information
                        </p>

                    </div>

                    <a href="categories"
                       class="btn btn-dark">

                        Back to Categories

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
                            Category Details
                        </h4>

                        <form action="update-category"
                              method="POST"
                              enctype="multipart/form-data">

                            <!-- ID -->

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $category['id']; ?>">

                            <!-- NAME -->

                            <div class="form-group">

                                <label>
                                    Category Name
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="category_name"
                                       id="category_name"
                                       value="<?php echo e($category['category_name']); ?>"
                                       required>

                            </div>

                            <!-- SLUG -->

                            <div class="form-group">

                                <label>
                                    Category Slug
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="category_slug"
                                       id="category_slug"
                                       value="<?php echo e($category['category_slug']); ?>"
                                       required>

                            </div>

                            <!-- DESCRIPTION -->

                            <div class="form-group">

                                <label>
                                    Description
                                </label>

                                <textarea class="form-control"
                                          rows="6"
                                          name="description"><?php echo e($category['description']); ?></textarea>

                            </div>

                            <!-- STATUS -->

                            <div class="form-group">

                                <label>
                                    Status
                                </label>

                                <select class="form-control"
                                        name="status">

                                    <option value="Active"
                                        <?php if($category['status'] == 'Active') echo 'selected'; ?>>

                                        Active

                                    </option>

                                    <option value="Inactive"
                                        <?php if($category['status'] == 'Inactive') echo 'selected'; ?>>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <!-- IMAGE -->

                            <div class="form-group">

                                <label>
                                    Replace Category Image
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="category_image"
                                       id="imageInput">

                            </div>

                            <!-- IMAGE PREVIEW -->

                            <div class="mb-4">

                                <?php if(!empty($category['category_image'])): ?>

                                    <img src="uploads/categories/<?php echo $category['category_image']; ?>"
                                         id="previewImage"
                                         style="
                                            width:120px;
                                            height:120px;
                                            object-fit:cover;
                                            border-radius:12px;
                                         ">

                                <?php else: ?>

                                    <img src="images/no-image.png"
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

                                Update Category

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

    $('#category_name').on('keyup', function(){

        let slug = $(this).val()
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/--+/g, '-');

        $('#category_slug').val(slug);

    });

});

</script>
<?php include "inc/footer.php"; ?>