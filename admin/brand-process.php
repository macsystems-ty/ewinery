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

    $brand_name = trim($_POST['brand_name'] ?? '');

    $brand_slug = trim($_POST['brand_slug'] ?? '');

    $description = trim($_POST['description'] ?? '');

    $status = trim($_POST['status'] ?? 'Active');

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if(empty($brand_name) || empty($brand_slug)){

        $_SESSION['error'] = "Category name and slug are required.";

        header("Location: brands");
        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | CHECK EXISTING SLUG
    |--------------------------------------------------------------------------
    */

    $check = $pdo->prepare("
        SELECT id
        FROM brands
        WHERE brand_slug = :slug
        LIMIT 1
    ");

    $check->execute([
        ':slug' => $brand_slug
    ]);

    if($check->rowCount() > 0){

        $_SESSION['error'] = "Category slug already exists.";

        header("Location: brands");
        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | IMAGE UPLOAD
    |--------------------------------------------------------------------------
    */

    $image_name = null;

    if(isset($_FILES['brand_logo']) &&
       $_FILES['brand_logo']['error'] == 0){

        $upload_dir = "uploads/brands/";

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

        $tmp_name = $_FILES['brand_logo']['tmp_name'];

        $original_name = $_FILES['brand_logo']['name'];

        $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        /*
        |--------------------------------------------------------------------------
        | ALLOWED TYPES
        |--------------------------------------------------------------------------
        */

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if(!in_array($extension, $allowed)){

            $_SESSION['error'] = "Invalid image format.";

            header("Location: brands");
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
        INSERT INTO brands (

            brand_name,
            brand_slug,
            brand_logo,
            description,
            status

        ) VALUES (

            :brand_name,
            :brand_slug,
            :brand_logo,
            :description,
            :status

        )
    ");

    $stmt->execute([

        ':brand_name' => $brand_name,

        ':brand_slug' => $brand_slug,

        ':brand_logo' => $image_name,

        ':description' => $description,

        ':status' => $status

    ]);

    /*
    |--------------------------------------------------------------------------
    | SUCCESS
    |--------------------------------------------------------------------------
    */

    $_SESSION['success'] = "Category added successfully.";

    header("Location: brands");
    exit;

}
?>