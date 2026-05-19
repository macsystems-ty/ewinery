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

    $_SESSION['error'] = "Invalid brand.";

    header("Location: brands");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH CATEGORY
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM brands
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$brand = $stmt->fetch();

if(!$brand){

    $_SESSION['error'] = "Brand not found.";

    header("Location: brands");
    exit;

}

/*
|--------------------------------------------------------------------------
| DELETE IMAGE
|--------------------------------------------------------------------------
*/

if(!empty($brand['brand_logo'])){

    $image_path = "uploads/brands/" . $brand['brand_logo'];

    if(file_exists($image_path)){

        unlink($image_path);

    }

}

/*
|--------------------------------------------------------------------------
| DELETE CATEGORY
|--------------------------------------------------------------------------
*/

$delete = $pdo->prepare("
    DELETE FROM brands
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

$_SESSION['success'] = "Brand deleted successfully.";

header("Location: brands");
exit;

?>