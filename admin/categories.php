<?php

$page_title = "Categories";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH CATEGORIES
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT *
    FROM categories
    ORDER BY id DESC LIMIT 0
");

$categories = $stmt->fetchAll();

?>
<!--================================*
            Main Content
*==================================-->

<div class="main_content_iner">

    <div class="container-fluid p-4">
    <!-- PAGE TITLE -->

    <div class="row mb-4">

        <div class="col-lg-12">

            <div class="d-flex align-items-center justify-content-between">

                <div>

                    <h3 class="mb-1">
                        Categories Management
                    </h3>

                    <p class="text-muted mb-0">
                        Manage wine & drinks product categories
                    </p>

                </div>

            </div>

        </div>

    </div>


    <div class="row">

        <!--================================*
                  ADD CATEGORY FORM
        *==================================-->

        <div class="col-lg-4">

            <div class="card">

                <div class="card-body">

                    <h4 class="header-title mb-4">
                        Add New Category
                    </h4>

                    <form action="category-process"
                          method="POST"
                          enctype="multipart/form-data">

                        <!-- CATEGORY NAME -->

                        <div class="form-group">

                            <label>
                                Category Name
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="category_name"
                                   id="category_name"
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
                                   required>

                            <small class="text-muted">
                                Example:
                                red-wines
                            </small>

                        </div>

                        <!-- IMAGE -->

                        <div class="form-group">

                            <label>
                                Category Image
                            </label>

                            <input type="file"
                                   class="form-control"
                                   name="category_image">

                        </div>

                        <!-- DESCRIPTION -->

                        <div class="form-group">

                            <label>
                                Description
                            </label>

                            <textarea class="form-control"
                                      rows="5"
                                      name="description"></textarea>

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

                            Add Category

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!--================================*
                 CATEGORIES TABLE
        *==================================-->

        <div class="col-lg-8">

            <div class="card">

                <div class="card-body">

                    <h4 class="header-title mb-4">
                        Categories List
                    </h4>

                    <div class="table-responsive">

                        <table class="table table-hover" id="categoriesTable">

                            <thead>

                                <tr>

                                    <th>
                                        Image
                                    </th>

                                    <th>
                                        Name
                                    </th>

                                    <th>
                                        Slug
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th>
                                        Created
                                    </th>

                                    <th>
                                        Actions
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                            <?php if(count($categories) > 0): ?>

                                <?php foreach($categories as $category): ?>

                                    <tr>

                                        <!-- IMAGE -->

                                        <td>

                                            <?php if(!empty($category['category_image'])): ?>

                                                <img src="uploads/categories/<?php echo $category['category_image']; ?>"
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

                                        <!-- NAME -->

                                        <td>

                                            <?php echo e($category['category_name']); ?>

                                        </td>

                                        <!-- SLUG -->

                                        <td>

                                            <?php echo e($category['category_slug']); ?>

                                        </td>

                                        <!-- STATUS -->

                                        <td>

                                            <?php if($category['status'] == 'Active'): ?>

                                                <span class="badge badge-success">
                                                    Active
                                                </span>

                                            <?php else: ?>

                                                <span class="badge badge-danger">
                                                    Inactive
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <!-- CREATED -->

                                        <td>

                                            <?php echo date('d M Y', strtotime($category['created_at'])); ?>

                                        </td>

                                        <!-- ACTIONS -->

                                        <td>

                                            <a href="edit-category?id=<?php echo $category['id']; ?>"
                                               class="btn btn-sm btn-info">

                                                Edit

                                            </a>
                                            <a href="category-delete?id=<?php echo $category['id']; ?>"
                                            class="btn btn-sm btn-danger delete-category">
                                                Delete

                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
</div>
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
<script>

$(document).ready(function(){

    /*
    |--------------------------------------------------------------------------
    | DATATABLE
    |--------------------------------------------------------------------------
    */

    $('#categoriesTable').DataTable({

        responsive: true,
        pageLength: 10,
        ordering: true,
        autoWidth: false

    });

    /*
    |--------------------------------------------------------------------------
    | DELETE CONFIRMATION
    |--------------------------------------------------------------------------
    */

    $('.delete-category').click(function(e){

        e.preventDefault();

        let deleteUrl = $(this).attr('href');
        Swal.fire({

            title: 'Delete Category?',

            text: "This action cannot be reversed.",

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d33',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Yes, Delete',

            cancelButtonText: 'Cancel'

        }).then((result) => {

            if(result.isConfirmed){

                window.location.href = deleteUrl;

            }

        });

    });

});

</script>


<?php include "inc/footer.php"; ?>