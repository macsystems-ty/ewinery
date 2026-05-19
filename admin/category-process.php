<?php
error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', 1);
require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| FORM SUBMISSION
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    /*
    |--------------------------------------------------------------------------
    | CLEAN INPUTS
    |--------------------------------------------------------------------------
    */

    $category_name = trim($_POST['category_name'] ?? '');

    $category_slug = trim($_POST['category_slug'] ?? '');

    $description = trim($_POST['description'] ?? '');

    $status = trim($_POST['status'] ?? 'Active');

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if(empty($category_name) || empty($category_slug)){

        $_SESSION['error'] = "Category name and slug are required.";

        header("Location: categories");
        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | CHECK EXISTING SLUG
    |--------------------------------------------------------------------------
    */

    $check = $pdo->prepare("
        SELECT id
        FROM categories
        WHERE category_slug = :slug
        LIMIT 1
    ");

    $check->execute([
        ':slug' => $category_slug
    ]);

    if($check->rowCount() > 0){

        $_SESSION['error'] = "Category slug already exists.";

        header("Location: categories");
        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | IMAGE UPLOAD
    |--------------------------------------------------------------------------
    */

    $image_name = null;

    if(isset($_FILES['category_image']) &&
       $_FILES['category_image']['error'] == 0){

        $upload_dir = "uploads/categories/";

        /*
        |--------------------------------------------------------------------------
        | CREATE DIRECTORY
        |--------------------------------------------------------------------------
        */

        if(!is_dir($upload_dir)){

            mkdir($upload_dir, 0777, true);

        }

        /*
        |--------------------------------------------------------------------------
        | FILE INFO
        |--------------------------------------------------------------------------
        */

        $tmp_name = $_FILES['category_image']['tmp_name'];

        $original_name = $_FILES['category_image']['name'];

        $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        /*
        |--------------------------------------------------------------------------
        | ALLOWED TYPES
        |--------------------------------------------------------------------------
        */

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if(!in_array($extension, $allowed)){

            $_SESSION['error'] = "Invalid image format.";

            header("Location: categories");
            exit;

        }

        /*
        |--------------------------------------------------------------------------
        | GENERATE IMAGE NAME
        |--------------------------------------------------------------------------
        */

        $image_name = time() . '_' . rand(1111,9999) . '.' . $extension;

        /*
        |--------------------------------------------------------------------------
        | MOVE FILE
        |--------------------------------------------------------------------------
        */

        move_uploaded_file(
            $tmp_name,
            $upload_dir . $image_name
        );

    }

    /*
    |--------------------------------------------------------------------------
    | INSERT CATEGORY
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        INSERT INTO categories (

            category_name,
            category_slug,
            category_image,
            description,
            status

        ) VALUES (

            :category_name,
            :category_slug,
            :category_image,
            :description,
            :status

        )
    ");

    $stmt->execute([

        ':category_name' => $category_name,

        ':category_slug' => $category_slug,

        ':category_image' => $image_name,

        ':description' => $description,

        ':status' => $status

    ]);

    /*
    |--------------------------------------------------------------------------
    | SUCCESS
    |--------------------------------------------------------------------------
    */

    $_SESSION['success'] = "Category added successfully.";

    header("Location: categories");
    exit;

}
?>