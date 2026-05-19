<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE AJAX REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);

    exit;

}

/*
|--------------------------------------------------------------------------
| IMAGE ID
|--------------------------------------------------------------------------
*/

$id = $_POST['id'] ?? '';

if(empty($id)){

    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid image ID'
    ]);

    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH IMAGE
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM product_images
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$image = $stmt->fetch();

if(!$image){

    echo json_encode([
        'status' => 'error',
        'message' => 'Image not found'
    ]);

    exit;

}

/*
|--------------------------------------------------------------------------
| DELETE FILE
|--------------------------------------------------------------------------
*/

$image_path = "uploads/products/gallery/" . $image['image'];

if(file_exists($image_path)){

    unlink($image_path);

}

/*
|--------------------------------------------------------------------------
| DELETE DB RECORD
|--------------------------------------------------------------------------
*/

$delete = $pdo->prepare("
    DELETE FROM product_images
    WHERE id = :id
");

$delete->execute([
    ':id' => $id
]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

echo json_encode([
    'status' => 'success',
    'message' => 'Image deleted successfully'
]);

exit;

?>