<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: products");
    exit;

}

/*
|--------------------------------------------------------------------------
| CLEAN INPUTS
|--------------------------------------------------------------------------
*/

$product_name = trim($_POST['product_name'] ?? '');

$product_slug = trim($_POST['product_slug'] ?? '');

$category_id = trim($_POST['category_id'] ?? '');

$brand_id = trim($_POST['brand_id'] ?? '');

$sku = trim($_POST['sku'] ?? '');

$barcode = trim($_POST['barcode'] ?? '');

$short_description = trim($_POST['short_description'] ?? '');

$full_description = trim($_POST['full_description'] ?? '');

$price = trim($_POST['price'] ?? 0);

$old_price = trim($_POST['old_price'] ?? null);

$quantity = trim($_POST['quantity'] ?? 0);

$low_stock_alert = trim($_POST['low_stock_alert'] ?? 5);

$alcohol_percentage = trim($_POST['alcohol_percentage'] ?? '');

$volume = trim($_POST['volume'] ?? '');

$weight = trim($_POST['weight'] ?? '');

$seo_title = trim($_POST['seo_title'] ?? '');

$seo_keywords = trim($_POST['seo_keywords'] ?? '');

$seo_description = trim($_POST['seo_description'] ?? '');

$product_status = trim($_POST['product_status'] ?? 'Active');

$featured = isset($_POST['featured']) ? 1 : 0;

$trending = isset($_POST['trending']) ? 1 : 0;

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if(empty($product_name) ||
   empty($product_slug) ||
   empty($category_id) ||
   empty($price)){

    $_SESSION['error'] = "Please fill all required fields.";

    header("Location: products");
    exit;

}

/*
|--------------------------------------------------------------------------
| CHECK SLUG
|--------------------------------------------------------------------------
*/

$check = $pdo->prepare("
    SELECT id
    FROM products
    WHERE product_slug = :slug
    LIMIT 1
");

$check->execute([
    ':slug' => $product_slug
]);

if($check->rowCount() > 0){

    $_SESSION['error'] = "Product slug already exists.";

    header("Location: products");
    exit;

}

/*
|--------------------------------------------------------------------------
| FEATURED IMAGE UPLOAD
|--------------------------------------------------------------------------
*/

$product_image = null;

if(isset($_FILES['product_image']) &&
   $_FILES['product_image']['error'] == 0){

    $upload_dir = "uploads/products/";

    if(!is_dir($upload_dir)){

        mkdir($upload_dir, 0777, true);

    }

    $tmp_name = $_FILES['product_image']['tmp_name'];

    $original_name = $_FILES['product_image']['name'];

    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','webp'];

    if(in_array($extension, $allowed)){

        $product_image = time().'_'.rand(1111,9999).'.'.$extension;

        move_uploaded_file(
            $tmp_name,
            $upload_dir . $product_image
        );

    }

}

/*
|--------------------------------------------------------------------------
| INSERT PRODUCT
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    INSERT INTO products (

        category_id,
        brand_id,
        product_name,
        product_slug,
        sku,
        short_description,
        full_description,
        product_image,
        price,
        old_price,
        quantity,
        low_stock_alert,
        alcohol_percentage,
        volume,
        weight,
        barcode,
        featured,
        trending,
        seo_title,
        seo_keywords,
        seo_description,
        product_status

    ) VALUES (

        :category_id,
        :brand_id,
        :product_name,
        :product_slug,
        :sku,
        :short_description,
        :full_description,
        :product_image,
        :price,
        :old_price,
        :quantity,
        :low_stock_alert,
        :alcohol_percentage,
        :volume,
        :weight,
        :barcode,
        :featured,
        :trending,
        :seo_title,
        :seo_keywords,
        :seo_description,
        :product_status

    )
");

$stmt->execute([

    ':category_id' => $category_id,

    ':brand_id' => $brand_id ?: null,

    ':product_name' => $product_name,

    ':product_slug' => $product_slug,

    ':sku' => $sku,

    ':short_description' => $short_description,

    ':full_description' => $full_description,

    ':product_image' => $product_image,

    ':price' => $price,

    ':old_price' => $old_price ?: null,

    ':quantity' => $quantity,

    ':low_stock_alert' => $low_stock_alert,

    ':alcohol_percentage' => $alcohol_percentage,

    ':volume' => $volume,

    ':weight' => $weight,

    ':barcode' => $barcode,

    ':featured' => $featured,

    ':trending' => $trending,

    ':seo_title' => $seo_title,

    ':seo_keywords' => $seo_keywords,

    ':seo_description' => $seo_description,

    ':product_status' => $product_status

]);

/*
|--------------------------------------------------------------------------
| PRODUCT ID
|--------------------------------------------------------------------------
*/

$product_id = $pdo->lastInsertId();

/*
|--------------------------------------------------------------------------
| GALLERY IMAGES
|--------------------------------------------------------------------------
*/

if(isset($_FILES['gallery'])){

    $gallery_dir = "uploads/products/gallery/";

    if(!is_dir($gallery_dir)){

        mkdir($gallery_dir, 0777, true);

    }

    foreach($_FILES['gallery']['tmp_name'] as $key => $tmp_name){

        if($_FILES['gallery']['error'][$key] == 0){

            $original_name = $_FILES['gallery']['name'][$key];

            $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

            $allowed = ['jpg','jpeg','png','webp'];

            if(in_array($extension, $allowed)){

                $gallery_image = time().'_'.rand(1111,9999).'.'.$extension;

                move_uploaded_file(
                    $tmp_name,
                    $gallery_dir . $gallery_image
                );

                /*
                |--------------------------------------------------------------------------
                | INSERT GALLERY IMAGE
                |--------------------------------------------------------------------------
                */

                $gallery_stmt = $pdo->prepare("
                    INSERT INTO product_images (

                        product_id,
                        image

                    ) VALUES (

                        :product_id,
                        :image

                    )
                ");

                $gallery_stmt->execute([

                    ':product_id' => $product_id,

                    ':image' => $gallery_image

                ]);

            }

        }

    }

}

/*
|--------------------------------------------------------------------------
| INVENTORY LOG
|--------------------------------------------------------------------------
*/

$inventory = $pdo->prepare("
    INSERT INTO inventory_logs (

        product_id,
        quantity_before,
        quantity_changed,
        quantity_after,
        action_type,
        note

    ) VALUES (

        :product_id,
        :quantity_before,
        :quantity_changed,
        :quantity_after,
        :action_type,
        :note

    )
");

$inventory->execute([

    ':product_id' => $product_id,

    ':quantity_before' => 0,

    ':quantity_changed' => $quantity,

    ':quantity_after' => $quantity,

    ':action_type' => 'Product Created',

    ':note' => 'Initial stock added during product creation'

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Product added successfully.";

header("Location: products");
exit;

?>