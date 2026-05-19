<?php

$page_title = "Products";

require_once "inc/auth.php";

include "inc/header.php";

/*
|--------------------------------------------------------------------------
| FETCH PRODUCTS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT
        products.*,
        categories.category_name,
        brands.brand_name

    FROM products

    LEFT JOIN categories
        ON categories.id = products.category_id

    LEFT JOIN brands
        ON brands.id = products.brand_id

    ORDER BY products.id DESC
");

$products = $stmt->fetchAll();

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

?>

<div class="main_content_iner">

    <div class="container-fluid p-4">

        <!-- PAGE HEADER -->

        <div class="row mb-4">

            <div class="col-lg-12">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1">
                            Products Management
                        </h3>

                        <p class="text-muted mb-0">
                            Manage wine & drinks inventory
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <div class="row">

            <!--================================*
                     ADD PRODUCT FORM
            *==================================-->

            <div class="col-lg-4">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">
                            Add Product
                        </h4>

                        <form action="product-process"
                              method="POST"
                              enctype="multipart/form-data">

                            <!-- PRODUCT NAME -->

                            <div class="form-group">

                                <label>
                                    Product Name
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="product_name"
                                       id="product_name"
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

                                    <option value="">
                                        Select Category
                                    </option>

                                    <?php foreach($categories as $category): ?>

                                        <option value="<?php echo $category['id']; ?>">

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

                                        <option value="<?php echo $brand['id']; ?>">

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
                                       name="sku">

                            </div>

                            <!-- BARCODE -->

                            <div class="form-group">

                                <label>
                                    Barcode
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="barcode">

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
                                       name="old_price">

                            </div>

                            <!-- QUANTITY -->

                            <div class="form-group">

                                <label>
                                    Quantity
                                </label>

                                <input type="number"
                                       class="form-control"
                                       name="quantity"
                                       value="0">

                            </div>

                            <!-- LOW STOCK -->

                            <div class="form-group">

                                <label>
                                    Low Stock Alert
                                </label>

                                <input type="number"
                                       class="form-control"
                                       name="low_stock_alert"
                                       value="5">

                            </div>

                            <!-- ALCOHOL PERCENTAGE -->

                            <div class="form-group">

                                <label>
                                    Alcohol Percentage
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="alcohol_percentage"
                                       placeholder="e.g 13%">

                            </div>

                            <!-- VOLUME -->

                            <div class="form-group">

                                <label>
                                    Volume
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="volume"
                                       placeholder="e.g 750ml">

                            </div>

                            <!-- WEIGHT -->

                            <div class="form-group">

                                <label>
                                    Weight
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="weight">

                            </div>

                            <!-- SHORT DESCRIPTION -->

                            <div class="form-group">

                                <label>
                                    Short Description
                                </label>

                                <textarea class="form-control"
                                          rows="3"
                                          name="short_description"></textarea>

                            </div>

                            <!-- FULL DESCRIPTION -->

                            <div class="form-group">

                                <label>
                                    Full Description
                                </label>

                                <textarea class="form-control summernote"
                                          rows="6"
                                          name="full_description"></textarea>

                            </div>

                            <!-- FEATURED IMAGE -->

                            <div class="form-group">

                                <label>
                                    Featured Image
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="product_image"
                                       id="imageInput">

                            </div>

                            <!-- PREVIEW -->

                            <div class="mb-4">

                                <img src="../images/no-image.jpg"
                                     id="previewImage"
                                     style="
                                        width:120px;
                                        height:120px;
                                        object-fit:cover;
                                        border-radius:12px;
                                     ">

                            </div>

                            <!-- GALLERY -->

                            <div class="form-group">

                                <label>
                                    Product Gallery
                                </label>

                                <input type="file"
                                       class="form-control"
                                       name="gallery[]"
                                       multiple>

                            </div>

                            <!-- FEATURED -->

                            <div class="form-group">

                                <label>

                                    <input type="checkbox"
                                           name="featured"
                                           value="1">

                                    Featured Product

                                </label>

                            </div>

                            <!-- TRENDING -->

                            <div class="form-group">

                                <label>

                                    <input type="checkbox"
                                           name="trending"
                                           value="1">

                                    Trending Product

                                </label>

                            </div>

                            <!-- SEO TITLE -->

                            <div class="form-group">

                                <label>
                                    SEO Title
                                </label>

                                <input type="text"
                                       class="form-control"
                                       name="seo_title">

                            </div>

                            <!-- SEO KEYWORDS -->

                            <div class="form-group">

                                <label>
                                    SEO Keywords
                                </label>

                                <textarea class="form-control"
                                          rows="3"
                                          name="seo_keywords"></textarea>

                            </div>

                            <!-- SEO DESCRIPTION -->

                            <div class="form-group">

                                <label>
                                    SEO Description
                                </label>

                                <textarea class="form-control"
                                          rows="4"
                                          name="seo_description"></textarea>

                            </div>

                            <!-- STATUS -->

                            <div class="form-group">

                                <label>
                                    Product Status
                                </label>

                                <select class="form-control"
                                        name="product_status">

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

                                Add Product

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <!--================================*
                     PRODUCTS TABLE
            *==================================-->

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body">

                        <h4 class="header-title mb-4">
                            Products List
                        </h4>

                        <div class="table-responsive">

                            <table class="table table-hover"
                                   id="productsTable">

                                <thead>

                                    <tr>

                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Brand</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Status</th>
                                        <th>Actions</th>

                                    </tr>

                                </thead>

                                <tbody>

                                <?php foreach($products as $product): ?>

                                    <tr>

                                        <!-- IMAGE -->

                                        <td>

                                            <?php if(!empty($product['product_image'])): ?>

                                                <img src="uploads/products/<?php echo $product['product_image']; ?>"
                                                     width="60"
                                                     height="60"
                                                     style="object-fit:cover;border-radius:10px;">

                                            <?php else: ?>

                                                <img src="../images/no-image.jpg"
                                                     width="60"
                                                     height="60"
                                                     style="object-fit:cover;border-radius:10px;">

                                            <?php endif; ?>

                                        </td>

                                        <!-- NAME -->

                                        <td>

                                            <?php echo e($product['product_name']); ?>

                                        </td>

                                        <!-- CATEGORY -->

                                        <td>

                                            <?php echo e($product['category_name']); ?>

                                        </td>

                                        <!-- BRAND -->

                                        <td>

                                            <?php echo e($product['brand_name']); ?>

                                        </td>

                                        <!-- PRICE -->

                                        <td>

                                            ₦<?php echo number_format($product['price'], 2); ?>

                                        </td>

                                        <!-- QUANTITY -->

                                        <td>

                                            <?php echo $product['quantity']; ?>

                                        </td>

                                        <!-- STATUS -->

                                        <td>

                                            <?php if($product['product_status'] == 'Active'): ?>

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

                                            <a href="edit-product?id=<?php echo $product['id']; ?>"
                                               class="btn btn-sm btn-info">

                                                Edit

                                            </a>

                                            <a href="product-delete?id=<?php echo $product['id']; ?>"
                                               class="btn btn-sm btn-danger delete-product">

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
    | PRODUCTS DATATABLE
    |--------------------------------------------------------------------------
    */

    $('#productsTable').DataTable({

        responsive: true,
        pageLength: 10,
        ordering: true,
        autoWidth: false

    });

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

    $('#imageInput').change(function(e){

        let reader = new FileReader();

        reader.onload = function(e){

            $('#previewImage').attr('src', e.target.result);

        }

        reader.readAsDataURL(this.files[0]);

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