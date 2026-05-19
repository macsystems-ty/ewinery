<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: categories");
    exit;

}

/*
|--------------------------------------------------------------------------
| GET DATA
|--------------------------------------------------------------------------
*/

$id = $_POST['id'] ?? '';

$category_name = trim($_POST['category_name'] ?? '');

$category_slug = trim($_POST['category_slug'] ?? '');

$description = trim($_POST['description'] ?? '');

$status = trim($_POST['status'] ?? 'Active');

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if(empty($id) || empty($category_name) || empty($category_slug)){

    $_SESSION['error'] = "All required fields must be filled.";

    header("Location: edit-category?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH CURRENT CATEGORY
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM categories
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$category = $stmt->fetch();

if(!$category){

    $_SESSION['error'] = "Category not found.";

    header("Location: categories");
    exit;

}

/*
|--------------------------------------------------------------------------
| CHECK DUPLICATE SLUG
|--------------------------------------------------------------------------
*/

$check = $pdo->prepare("
    SELECT id
    FROM categories
    WHERE category_slug = :slug
    AND id != :id
    LIMIT 1
");

$check->execute([
    ':slug' => $category_slug,
    ':id' => $id
]);

if($check->rowCount() > 0){

    $_SESSION['error'] = "Slug already exists.";

    header("Location: edit-category?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| KEEP CURRENT IMAGE
|--------------------------------------------------------------------------
*/

$image_name = $category['category_image'];

/*
|--------------------------------------------------------------------------
| NEW IMAGE UPLOAD
|--------------------------------------------------------------------------
*/

if(isset($_FILES['category_image']) &&
   $_FILES['category_image']['error'] == 0){

    $upload_dir = "uploads/categories/";

    $tmp_name = $_FILES['category_image']['tmp_name'];

    $original_name = $_FILES['category_image']['name'];

    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','webp'];

    if(in_array($extension, $allowed)){

        /*
        |--------------------------------------------------------------------------
        | DELETE OLD IMAGE
        |--------------------------------------------------------------------------
        */

        if(!empty($category['category_image']) &&
           file_exists($upload_dir . $category['category_image'])){

            unlink($upload_dir . $category['category_image']);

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
| UPDATE CATEGORY
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE categories
    SET

        category_name = :category_name,
        category_slug = :category_slug,
        category_image = :category_image,
        description = :description,
        status = :status

    WHERE id = :id
");

$update->execute([

    ':category_name' => $category_name,

    ':category_slug' => $category_slug,

    ':category_image' => $image_name,

    ':description' => $description,

    ':status' => $status,

    ':id' => $id

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Category updated successfully.";

header("Location: categories");
exit;
?>