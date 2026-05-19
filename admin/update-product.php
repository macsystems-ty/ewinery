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
| PRODUCT ID
|--------------------------------------------------------------------------
*/

$id = $_POST['id'] ?? '';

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

$product_stmt = $pdo->prepare("
    SELECT *
    FROM products
    WHERE id = :id
    LIMIT 1
");

$product_stmt->execute([
    ':id' => $id
]);

$product = $product_stmt->fetch();

if(!$product){

    $_SESSION['error'] = "Product not found.";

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

$price = trim($_POST['price'] ?? 0);

$old_price = trim($_POST['old_price'] ?? null);

$quantity = trim($_POST['quantity'] ?? 0);

$short_description = trim($_POST['short_description'] ?? '');

$full_description = trim($_POST['full_description'] ?? '');

$product_status = trim($_POST['product_status'] ?? 'Active');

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

    header("Location: edit-product?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| CHECK SLUG
|--------------------------------------------------------------------------
*/

$slug_stmt = $pdo->prepare("
    SELECT id
    FROM products
    WHERE product_slug = :slug
    AND id != :id
    LIMIT 1
");

$slug_stmt->execute([
    ':slug' => $product_slug,
    ':id' => $id
]);

if($slug_stmt->rowCount() > 0){

    $_SESSION['error'] = "Product slug already exists.";

    header("Location: edit-product?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| FEATURED IMAGE
|--------------------------------------------------------------------------
*/

$product_image = $product['product_image'];

if(isset($_FILES['product_image']) &&
   $_FILES['product_image']['error'] == 0){

    $upload_dir = "uploads/products/";

    /*
    |--------------------------------------------------------------------------
    | DELETE OLD IMAGE
    |--------------------------------------------------------------------------
    */

    if(!empty($product['product_image'])){

        $old_image = $upload_dir . $product['product_image'];

        if(file_exists($old_image)){

            unlink($old_image);

        }

    }

    /*
    |--------------------------------------------------------------------------
    | UPLOAD NEW IMAGE
    |--------------------------------------------------------------------------
    */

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
| UPDATE PRODUCT
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE products SET

        category_id = :category_id,
        brand_id = :brand_id,
        product_name = :product_name,
        product_slug = :product_slug,
        sku = :sku,
        short_description = :short_description,
        full_description = :full_description,
        product_image = :product_image,
        price = :price,
        old_price = :old_price,
        quantity = :quantity,
        product_status = :product_status

    WHERE id = :id
");

$update->execute([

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

    ':product_status' => $product_status,

    ':id' => $id

]);

/*
|--------------------------------------------------------------------------
| INVENTORY LOG
|--------------------------------------------------------------------------
*/

$old_quantity = $product['quantity'];

if($old_quantity != $quantity){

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

        ':product_id' => $id,

        ':quantity_before' => $old_quantity,

        ':quantity_changed' => ($quantity - $old_quantity),

        ':quantity_after' => $quantity,

        ':action_type' => 'Inventory Updated',

        ':note' => 'Stock updated during product edit'

    ]);

}

/*
|--------------------------------------------------------------------------
| GALLERY UPLOADS
|--------------------------------------------------------------------------
*/

if(isset($_FILES['gallery'])){

    $gallery_dir = "uploads/products/gallery/";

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
                | INSERT IMAGE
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

                    ':product_id' => $id,

                    ':image' => $gallery_image

                ]);

            }

        }

    }

}

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Product updated successfully.";

header("Location: edit-product?id=".$id);
exit;

?>