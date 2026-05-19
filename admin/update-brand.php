<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: brands");
    exit;

}

/*
|--------------------------------------------------------------------------
| GET DATA
|--------------------------------------------------------------------------
*/

$id = $_POST['id'] ?? '';

$brand_name = trim($_POST['brand_name'] ?? '');

$brand_slug = trim($_POST['brand_slug'] ?? '');

$description = trim($_POST['description'] ?? '');

$status = trim($_POST['status'] ?? 'Active');

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if(empty($id) || empty($brand_name) || empty($brand_slug)){

    $_SESSION['error'] = "All required fields must be filled.";

    header("Location: edit-brand?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH CURRENT BRAND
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
| CHECK DUPLICATE SLUG
|--------------------------------------------------------------------------
*/

$check = $pdo->prepare("
    SELECT id
    FROM brands
    WHERE brand_slug = :slug
    AND id != :id
    LIMIT 1
");

$check->execute([
    ':slug' => $brand_slug,
    ':id' => $id
]);

if($check->rowCount() > 0){

    $_SESSION['error'] = "Slug already exists.";

    header("Location: edit-brand?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| KEEP CURRENT IMAGE
|--------------------------------------------------------------------------
*/

$image_name = $brand['brand_logo'];

/*
|--------------------------------------------------------------------------
| NEW IMAGE UPLOAD
|--------------------------------------------------------------------------
*/

if(isset($_FILES['brand_logo']) &&
   $_FILES['brand_logo']['error'] == 0){

    $upload_dir = "uploads/brands/";

    $tmp_name = $_FILES['brand_logo']['tmp_name'];

    $original_name = $_FILES['brand_logo']['name'];

    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','webp'];

    if(in_array($extension, $allowed)){

        /*
        |--------------------------------------------------------------------------
        | DELETE OLD IMAGE
        |--------------------------------------------------------------------------
        */

        if(!empty($brand['brand_logo']) &&
           file_exists($upload_dir . $brand['brand_logo'])){

            unlink($upload_dir . $brand['brand_logo']);

        }

        /*
        |--------------------------------------------------------------------------
        | UPLOAD NEW
        |--------------------------------------------------------------------------
        */

        $image_name = time().'_'.rand(1111,9999).'.'.$extension;

        move_uploaded_file(
            $tmp_name,
            $upload_dir . $image_name
        );

    }

}

/*
|--------------------------------------------------------------------------
| UPDATE BRAND
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE brands
    SET

        brand_name = :brand_name,
        brand_slug = :brand_slug,
        brand_logo = :brand_logo,
        description = :description,
        status = :status

    WHERE id = :id
");

$update->execute([

    ':brand_name' => $brand_name,

    ':brand_slug' => $brand_slug,

    ':brand_logo' => $image_name,

    ':description' => $description,

    ':status' => $status,

    ':id' => $id

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Brand updated successfully.";

header("Location: brands");
exit;
?>