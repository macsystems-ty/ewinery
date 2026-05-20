<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| BANNER ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? '';

if(empty($id)){

    $_SESSION['error'] = "Invalid banner.";

    header("Location: banners");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH BANNER
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM banners
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$banner = $stmt->fetch();

if(!$banner){

    $_SESSION['error'] = "Banner not found.";

    header("Location: banners");
    exit;

}

/*
|--------------------------------------------------------------------------
| DELETE IMAGE
|--------------------------------------------------------------------------
*/

$image_path =
    "uploads/banners/" . $banner['banner_image'];

if(
    !empty($banner['banner_image']) &&
    file_exists($image_path)
){

    unlink($image_path);

}

/*
|--------------------------------------------------------------------------
| DELETE BANNER
|--------------------------------------------------------------------------
*/

$delete = $pdo->prepare("
    DELETE FROM banners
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

$_SESSION['success'] = "Banner deleted successfully.";

header("Location: banners");
exit;

?>