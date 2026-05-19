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

    $_SESSION['error'] = "Invalid category.";

    header("Location: categories");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH CATEGORY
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
| DELETE IMAGE
|--------------------------------------------------------------------------
*/

if(!empty($category['category_image'])){

    $image_path = "uploads/categories/" . $category['category_image'];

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
    DELETE FROM categories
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

$_SESSION['success'] = "Category deleted successfully.";

header("Location: categories");
exit;

?>