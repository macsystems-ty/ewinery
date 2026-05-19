<?php

$page_title = "Brands";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH CATEGORIES
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT *
    FROM brands
    ORDER BY id DESC
");

$brands = $stmt->fetchAll();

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
                        Brands Management
                    </h3>

                    <p class="text-muted mb-0">
                        Manage wine & drinks product brands
                    </p>

                </div>

            </div>

        </div>

    </div>


    <div class="row">

        <!--================================*
                  ADD BRAND FORM
        *==================================-->

        <div class="col-lg-4">

            <div class="card">

                <div class="card-body">

                    <h4 class="header-title mb-4">
                        Add New Brand
                    </h4>

                    <form action="brand-process"
                          method="POST"
                          enctype="multipart/form-data">

                        <!-- BRAND NAME -->

                        <div class="form-group">

                            <label>
                                Brand Name
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="brand_name"
                                   id="brand_name"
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
                                   required>

                            <small class="text-muted">
                                Example:
                                red-wines
                            </small>

                        </div>

                        <!-- IMAGE -->

                        <div class="form-group">

                            <label>
                                Brand Image
                            </label>

                            <input type="file"
                                   class="form-control"
                                   name="brand_logo">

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

                            Add Brand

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
                        Brands List
                    </h4>

                    <div class="table-responsive">

                        <table class="table table-hover" id="brandsTable">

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

                            <?php if(count($brands) > 0): ?>

                                <?php foreach($brands as $brand): ?>

                                    <tr>

                                        <!-- IMAGE -->

                                        <td>

                                            <?php if(!empty($brand['brand_logo'])): ?>

                                                <img src="uploads/brands/<?php echo $brand['brand_logo']; ?>"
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

                                            <?php echo e($brand['brand_name']); ?>

                                        </td>

                                        <!-- SLUG -->

                                        <td>

                                            <?php echo e($brand['brand_slug']); ?>

                                        </td>

                                        <!-- STATUS -->

                                        <td>

                                            <?php if($brand['status'] == 'Active'): ?>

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

                                            <?php echo date('d M Y', strtotime($brand['created_at'])); ?>

                                        </td>

                                        <!-- ACTIONS -->

                                        <td>

                                            <a href="edit-brand?id=<?php echo $brand['id']; ?>"
                                               class="btn btn-sm btn-info">

                                                Edit

                                            </a>
                                            <a href="brand-delete?id=<?php echo $brand['id']; ?>"
                                            class="btn btn-sm btn-danger delete-brand">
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
<script>

$(document).ready(function(){

    /*
    |--------------------------------------------------------------------------
    | DATATABLE
    |--------------------------------------------------------------------------
    */

    $('#brandsTable').DataTable({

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

    $('.delete-brand').click(function(e){

        e.preventDefault();

        let deleteUrl = $(this).attr('href');
        Swal.fire({

            title: 'Delete Brand?',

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