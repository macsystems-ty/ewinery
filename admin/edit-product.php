<?php

$page_title = "Edit Product";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| VALIDATE ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid product.";

    header("Location: products");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH PRODUCT
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM products
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$product = $stmt->fetch();

if(!$product){

    $_SESSION['error'] = "Product not found.";

    header("Location: products");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH CATEGORIES
|--------------------------------------------------------------------------
*/

$categories_stmt = $pdo->query("
    SELECT *
    FROM categories
    WHERE status = 'Active'
    ORDER BY category_name ASC
");

$categories = $categories_stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| FETCH BRANDS
|--------------------------------------------------------------------------
*/

$brands_stmt = $pdo->query("
    SELECT *
    FROM brands
    WHERE status = 'Active'
    ORDER BY brand_name ASC
");

$brands = $brands_stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| FETCH GALLERY IMAGES
|--------------------------------------------------------------------------
*/

$gallery_stmt = $pdo->prepare("
    SELECT *
    FROM product_images
    WHERE product_id = :product_id
    ORDER BY id DESC
");

$gallery_stmt->execute([
    ':product_id' => $id
]);

$gallery_images = $gallery_stmt->fetchAll();

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">
                            Edit Product
                        </h3>

                        <p class="text-muted mb-0">
                            Update product information
                        </p>

                    </div>

                    <a href="products"
                       class="btn btn-dark">

                        Back to Products

                    </a>

                </div>

            </div>

        </div>

        <div class="row">

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body">

                        <form action="update-product"
                              method="POST"
                              enctype="multipart/form-data">

                            <!-- PRODUCT ID -->

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $product['id']; ?>">

                            <!-- PRODUCT NAME -->

                            <div class="form-group">

                                <label>
                                    Product Name
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="product_name"
                                       id="product_name"
                                       value="<?php echo e($product['product_name']); ?>"
                                       required>

                            </div>

                            <!-- SLUG -->

                            <div class="form-group">

                                <label>
                                    Product Slug
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="product_slug"
                                       id="product_slug"
                                       value="<?php echo e($product['product_slug']); ?>"
                                       required>

                            </div>

                            <!-- CATEGORY -->

                            <div class="form-group">

                                <label>
                                    Category
                                </label>

                                <select class="form-control select2"
                                        name="category_id"
                                        required>

                                    <?php foreach($categories as $category): ?>

                                        <option value="<?php echo $category['id']; ?>"

                                            <?php if($product['category_id'] == $category['id']) echo 'selected'; ?>>

                                            <?php echo e($category['category_name']); ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <!-- BRAND -->

                            <div class="form-group">

                                <label>
                                    Brand
                                </label>

                                <select class="form-control select2"
                                        name="brand_id">

                                    <option value="">
                                        Select Brand
                                    </option>

                                    <?php foreach($brands as $brand): ?>

                                        <option value="<?php echo $brand['id']; ?>"

                                            <?php if($product['brand_id'] == $brand['id']) echo 'selected'; ?>>

                                            <?php echo e($brand['brand_name']); ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <!-- SKU -->

                            <div class="form-group">

                                <label>
                                    SKU
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="sku"
                                       value="<?php echo e($product['sku']); ?>">

                            </div>

                            <!-- PRICE -->

                            <div class="form-group">

                                <label>
                                    Price
                                </label>

                                <input type="number"
                                       step="0.01"
                                       class="form-control"
                                       name="price"
                                       value="<?php echo $product['price']; ?>"
                                       required>

                            </div>

                            <!-- OLD PRICE -->

                            <div class="form-group">

                                <label>
                                    Old Price
                                </label>

                                <input type="number"
                                       step="0.01"
                                       class="form-control"
                                       name="old_price"
                                       value="<?php echo $product['old_price']; ?>">

                            </div>

                            <!-- QUANTITY -->

                            <div class="form-group">

                                <label>
                                    Quantity
                                </label>

                                <input type="number"
                                       class="form-control"
                                       name="quantity"
                                       value="<?php echo $product['quantity']; ?>">

                            </div>

                            <!-- SHORT DESCRIPTION -->

                            <div class="form-group">

                                <label>
                                    Short Description
                                </label>

                                <textarea class="form-control"
                                          rows="3"
                                          name="short_description"><?php echo e($product['short_description']); ?></textarea>

                            </div>

                            <!-- FULL DESCRIPTION -->

                            <div class="form-group">

                                <label>
                                    Full Description
                                </label>

                                <textarea class="form-control summernote"
                                          rows="6"
                                          name="full_description"><?php echo e($product['full_description']); ?></textarea>

                            </div>

                            <!-- FEATURED IMAGE -->

                            <div class="form-group">

                                <label>
                                    Replace Featured Image
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="product_image"
                                       id="imageInput">

                            </div>

                            <!-- PREVIEW -->

                            <div class="mb-4">

                                <?php if(!empty($product['product_image'])): ?>

                                    <img src="uploads/products/<?php echo $product['product_image']; ?>"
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

                            <!-- GALLERY UPLOAD -->

                            <div class="form-group">

                                <label>
                                    Add Gallery Images
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="gallery[]"
                                       multiple>

                            </div>

                            <!-- GALLERY DISPLAY -->

                            <div class="row mt-4">

                                <?php foreach($gallery_images as $image): ?>

                                    <div class="col-md-3 mb-3 gallery-item-<?php echo $image['id']; ?>">

                                        <div class="position-relative">

                                            <img src="uploads/products/gallery/<?php echo $image['image']; ?>"
                                                 class="img-fluid rounded">

                                            <a href="javascript:void(0)"
                                                class="btn btn-danger btn-sm delete-gallery-image"
                                                data-id="<?php echo $image['id']; ?>">

                                                ×

                                            </a>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <!-- STATUS -->

                            <div class="form-group mt-4">

                                <label>
                                    Product Status
                                </label>

                                <select class="form-control"
                                        name="product_status">

                                    <option value="Active"

                                        <?php if($product['product_status'] == 'Active') echo 'selected'; ?>>

                                        Active

                                    </option>

                                    <option value="Inactive"

                                        <?php if($product['product_status'] == 'Inactive') echo 'selected'; ?>>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <!-- BUTTON -->

                            <button type="submit"
                                    class="btn btn-primary">

                                Update Product

                            </button>

                        </form>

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
    | AUTO SLUG
    |--------------------------------------------------------------------------
    */

    $('#product_name').on('keyup', function(){

        let slug = $(this).val()
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/--+/g, '-');

        $('#product_slug').val(slug);

    });

    /*
    |--------------------------------------------------------------------------
    | IMAGE PREVIEW
    |--------------------------------------------------------------------------
    */

    $('#imageInput').change(function(){

        let reader = new FileReader();

        reader.onload = function(e){

            $('#previewImage').attr('src', e.target.result);

        }

        reader.readAsDataURL(this.files[0]);

    });

    /*
    |--------------------------------------------------------------------------
    | AJAX GALLERY DELETE
    |--------------------------------------------------------------------------
    */

    $('.delete-gallery-image').click(function(){

        let imageId = $(this).data('id');

        Swal.fire({

            title: 'Delete Image?',

            text: 'This image will be removed permanently.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d33',

            confirmButtonText: 'Delete'

        }).then((result) => {

            if(result.isConfirmed){

                $.ajax({

                    url: 'delete-product-image',

                    type: 'POST',

                    data: {
                        id: imageId
                    },

                    success: function(response){

                        let res = JSON.parse(response);

                        if(res.status == 'success'){

                            $('.gallery-item-' + imageId).fadeOut(300);

                            Swal.fire({

                                icon: 'success',

                                title: 'Deleted',

                                text: res.message,

                                timer: 2000,

                                showConfirmButton: false

                            });

                        } else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Error',

                                text: res.message

                            });

                        }

                    }

                });

            }

        });

    });
    /*
    |--------------------------------------------------------------------------
    | SUMMERNOTE
    |--------------------------------------------------------------------------
    */

    $('.summernote').summernote({

        height: 250,

        placeholder: 'Write detailed product description...',

        toolbar: [

            ['style', ['style']],

            ['font', ['bold', 'underline', 'clear']],

            ['color', ['color']],

            ['para', ['ul', 'ol', 'paragraph']],

            ['table', ['table']],

            ['insert', ['link']],

            ['view', ['fullscreen', 'codeview']]

        ]

    });
    /*
    |--------------------------------------------------------------------------
    | SELECT2
    |--------------------------------------------------------------------------
    */

    $('.select2').select2({

        width: '100%',

        placeholder: 'Select Option',

        allowClear: true

    });
});

</script>