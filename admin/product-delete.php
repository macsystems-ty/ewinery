<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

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
| DELETE FEATURED IMAGE
|--------------------------------------------------------------------------
*/

if(!empty($product['product_image'])){

    $featured_image = "uploads/products/" . $product['product_image'];

    if(file_exists($featured_image)){

        unlink($featured_image);

    }

}

/*
|--------------------------------------------------------------------------
| FETCH GALLERY IMAGES
|--------------------------------------------------------------------------
*/

$gallery_stmt = $pdo->prepare("
    SELECT *
    FROM product_images
    WHERE product_id = :product_id
");

$gallery_stmt->execute([
    ':product_id' => $id
]);

$gallery_images = $gallery_stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| DELETE GALLERY FILES
|--------------------------------------------------------------------------
*/

foreach($gallery_images as $image){

    $gallery_path = "uploads/products/gallery/" . $image['image'];

    if(file_exists($gallery_path)){

        unlink($gallery_path);

    }

}

/*
|--------------------------------------------------------------------------
| DELETE GALLERY RECORDS
|--------------------------------------------------------------------------
*/

$delete_gallery = $pdo->prepare("
    DELETE FROM product_images
    WHERE product_id = :product_id
");

$delete_gallery->execute([
    ':product_id' => $id
]);

/*
|--------------------------------------------------------------------------
| DELETE INVENTORY LOGS
|--------------------------------------------------------------------------
*/

$delete_logs = $pdo->prepare("
    DELETE FROM inventory_logs
    WHERE product_id = :product_id
");

$delete_logs->execute([
    ':product_id' => $id
]);

/*
|--------------------------------------------------------------------------
| DELETE PRODUCT
|--------------------------------------------------------------------------
*/

$delete_product = $pdo->prepare("
    DELETE FROM products
    WHERE id = :id
");

$delete_product->execute([
    ':id' => $id
]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Product deleted successfully.";

header("Location: products");
exit;

?>