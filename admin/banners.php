<?php

$page_title = "Banners Management";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH BANNERS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT *
    FROM banners
    ORDER BY sort_order ASC, id DESC
");

$banners = $stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">
                            Banners Management
                        </h3>

                        <p class="text-muted mb-0">
                            Manage homepage banners & sliders
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <div class="row">

            <!--================================*
                    CREATE BANNER
            *==================================-->

            <div class="col-lg-4">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Add Banner

                        </h4>

                        <form action="create-banner"
                              method="POST"
                              enctype="multipart/form-data">

                            <!-- TITLE -->

                            <div class="form-group">

                                <label>
                                    Banner Title
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="banner_title"
                                       required>

                            </div>

                            <!-- SUBTITLE -->

                            <div class="form-group">

                                <label>
                                    Subtitle
                                </label>

                                <textarea class="form-control"
                                          rows="3"
                                          name="subtitle"></textarea>

                            </div>

                            <!-- BUTTON TEXT -->

                            <div class="form-group">

                                <label>
                                    Button Text
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="button_text"
                                       placeholder="Shop Now">

                            </div>

                            <!-- IMAGE -->

                            <div class="form-group">

                                <label>
                                    Banner Image
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="banner_image"
                                       id="bannerImageInput"
                                       required>

                            </div>

                            <!-- IMAGE PREVIEW -->

                            <div class="mb-4">

                                <img src="images/no-image.png"
                                     id="bannerPreview"
                                     width="100%"
                                     height="200"
                                     style="
                                        object-fit:cover;
                                        border-radius:12px;
                                     ">

                            </div>

                            <!-- LINK -->

                            <div class="form-group">

                                <label>
                                    Banner Link
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="banner_link">

                            </div>

                            <!-- POSITION -->

                            <div class="form-group">

                                <label>
                                    Banner Position
                                </label>

                                <select class="form-control"
                                        name="banner_position">

                                    <option value="Homepage Slider">

                                        Homepage Slider

                                    </option>

                                    <option value="Homepage Banner">

                                        Homepage Banner

                                    </option>

                                    <option value="Sidebar Banner">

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
                                       value="0">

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

                                Upload Banner

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <!--================================*
                    BANNERS TABLE
            *==================================-->

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">

                            Banners List

                        </h4>

                        <div class="table-responsive">

                            <table class="table table-hover"
                                   id="bannersTable">

                                <thead>

                                    <tr>

                                        <th>Image</th>
                                        <th>Banner</th>
                                        <th>Position</th>
                                        <th>Sort</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php if(count($banners) > 0): ?>

                                    <?php foreach($banners as $banner): ?>

                                        <tr>

                                            <!-- IMAGE -->

                                            <td>

                                                <img src="uploads/banners/<?php echo $banner['banner_image']; ?>"
                                                     width="120"
                                                     height="70"
                                                     style="
                                                        object-fit:cover;
                                                        border-radius:10px;
                                                     ">

                                            </td>

                                            <!-- BANNER INFO -->

                                            <td>

                                                <strong>

                                                    <?php echo e($banner['banner_title']); ?>

                                                </strong>

                                                <?php if(!empty($banner['subtitle'])): ?>

                                                    <br>

                                                    <small class="text-muted">

                                                        <?php echo e($banner['subtitle']); ?>

                                                    </small>

                                                <?php endif; ?>

                                                <?php if(!empty($banner['button_text'])): ?>

                                                    <br>

                                                    <span class="badge badge-info mt-1">

                                                        CTA:
                                                        <?php echo e($banner['button_text']); ?>

                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <!-- POSITION -->

                                            <td>

                                                <?php echo e($banner['banner_position']); ?>

                                            </td>

                                            <!-- SORT -->

                                            <td>

                                                <?php echo $banner['sort_order']; ?>

                                            </td>

                                            <!-- STATUS -->

                                            <td>

                                                <?php if($banner['status'] == 'Active'): ?>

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

                                                <?php echo date('d M Y', strtotime($banner['created_at'])); ?>

                                            </td>

                                            <!-- ACTIONS -->

                                            <td>

                                                <a href="edit-banner?id=<?php echo $banner['id']; ?>"
                                                   class="btn btn-sm btn-info">

                                                    Edit

                                                </a>

                                                <a href="delete-banner?id=<?php echo $banner['id']; ?>"
                                                   class="btn btn-sm btn-danger delete-banner">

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

<?php include "inc/footer.php"; ?>

<script>

$(document).ready(function(){

    /*
    |--------------------------------------------------------------------------
    | DATATABLE
    |--------------------------------------------------------------------------
    */

    $('#bannersTable').DataTable({

        responsive: true,

        pageLength: 10,

        ordering: true,

        autoWidth: false

    });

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

    /*
    |--------------------------------------------------------------------------
    | DELETE BANNER
    |--------------------------------------------------------------------------
    */

    $('.delete-banner').click(function(e){

        e.preventDefault();

        let deleteUrl = $(this).attr('href');

        Swal.fire({

            title: 'Delete Banner?',

            text: 'This banner will be deleted permanently.',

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

<?php include "inc/scripts.php"; ?>