<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: banners");
    exit;

}

/*
|--------------------------------------------------------------------------
| INPUTS
|--------------------------------------------------------------------------
*/

$banner_title = trim($_POST['banner_title'] ?? '');

$subtitle = trim($_POST['subtitle'] ?? '');

$button_text = trim($_POST['button_text'] ?? '');

$banner_link = trim($_POST['banner_link'] ?? '');

$banner_position = trim($_POST['banner_position'] ?? '');

$sort_order = (int)($_POST['sort_order'] ?? 0);

$status = trim($_POST['status'] ?? 'Active');

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if(
    empty($banner_title) ||
    !isset($_FILES['banner_image'])
){

    $_SESSION['error'] = "Please fill all required fields.";

    header("Location: banners");
    exit;

}

/*
|--------------------------------------------------------------------------
| IMAGE UPLOAD
|--------------------------------------------------------------------------
*/

$banner_image = '';

if($_FILES['banner_image']['error'] == 0){

    $upload_dir = "uploads/banners/";

    if(!is_dir($upload_dir)){

        mkdir($upload_dir, 0777, true);

    }

    $tmp_name = $_FILES['banner_image']['tmp_name'];

    $original_name = $_FILES['banner_image']['name'];

    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if(in_array($extension, $allowed)){

        $banner_image =
            time().'_'.rand(1111,9999).'.'.$extension;

        move_uploaded_file(
            $tmp_name,
            $upload_dir.$banner_image
        );

    } else {

        $_SESSION['error'] = "Invalid image format.";

        header("Location: banners");
        exit;

    }

}

/*
|--------------------------------------------------------------------------
| INSERT BANNER
|--------------------------------------------------------------------------
*/

$insert = $pdo->prepare("
    INSERT INTO banners (

        banner_title,
        subtitle,
        button_text,
        banner_image,
        banner_link,
        banner_position,
        sort_order,
        status

    ) VALUES (

        :banner_title,
        :subtitle,
        :button_text,
        :banner_image,
        :banner_link,
        :banner_position,
        :sort_order,
        :status

    )
");

$insert->execute([

    ':banner_title' => $banner_title,

    ':subtitle' => $subtitle,

    ':button_text' => $button_text,

    ':banner_image' => $banner_image,

    ':banner_link' => $banner_link,

    ':banner_position' => $banner_position,

    ':sort_order' => $sort_order,

    ':status' => $status

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Banner uploaded successfully.";

header("Location: banners");
exit;

?>