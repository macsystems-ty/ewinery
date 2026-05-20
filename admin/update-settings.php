<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: settings");
    exit;

}

/*
|--------------------------------------------------------------------------
| FETCH SETTINGS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT *
    FROM settings
    LIMIT 1
");

$settings = $stmt->fetch();

if(!$settings){

    $_SESSION['error'] = "Settings record not found.";

    header("Location: settings");
    exit;

}

/*
|--------------------------------------------------------------------------
| INPUTS
|--------------------------------------------------------------------------
*/

$site_name = trim($_POST['site_name'] ?? '');

$site_email = trim($_POST['site_email'] ?? '');

$site_phone = trim($_POST['site_phone'] ?? '');

$currency = trim($_POST['currency'] ?? 'NGN');

$paystack_public_key =
    trim($_POST['paystack_public_key'] ?? '');

$paystack_secret_key =
    trim($_POST['paystack_secret_key'] ?? '');

$flutterwave_public_key =
    trim($_POST['flutterwave_public_key'] ?? '');

$flutterwave_secret_key =
    trim($_POST['flutterwave_secret_key'] ?? '');

$paypal_client_id =
    trim($_POST['paypal_client_id'] ?? '');

$paypal_secret =
    trim($_POST['paypal_secret'] ?? '');

$seo_meta_title =
    trim($_POST['seo_meta_title'] ?? '');

$seo_meta_keywords =
    trim($_POST['seo_meta_keywords'] ?? '');

$seo_meta_description =
    trim($_POST['seo_meta_description'] ?? '');

$old_logo =
    trim($_POST['old_logo'] ?? '');

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if(empty($site_name)){

    $_SESSION['error'] = "Site name is required.";

    header("Location: settings");
    exit;

}

/*
|--------------------------------------------------------------------------
| LOGO UPLOAD
|--------------------------------------------------------------------------
*/

$site_logo = $old_logo;

if(
    isset($_FILES['site_logo']) &&
    $_FILES['site_logo']['error'] == 0
){

    $upload_dir = "uploads/settings/";

    if(!is_dir($upload_dir)){

        mkdir($upload_dir, 0777, true);

    }

    $tmp_name = $_FILES['site_logo']['tmp_name'];

    $original_name = $_FILES['site_logo']['name'];

    $extension = strtolower(
        pathinfo($original_name, PATHINFO_EXTENSION)
    );

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if(in_array($extension, $allowed)){

        /*
        |--------------------------------------------------------------------------
        | DELETE OLD LOGO
        |--------------------------------------------------------------------------
        */

        if(
            !empty($old_logo) &&
            file_exists($upload_dir.$old_logo)
        ){

            unlink($upload_dir.$old_logo);

        }

        /*
        |--------------------------------------------------------------------------
        | NEW LOGO
        |--------------------------------------------------------------------------
        */

        $site_logo =
            time().'_'.rand(1111,9999).'.'.$extension;

        move_uploaded_file(
            $tmp_name,
            $upload_dir.$site_logo
        );

    } else {

        $_SESSION['error'] = "Invalid logo format.";

        header("Location: settings");
        exit;

    }

}

/*
|--------------------------------------------------------------------------
| UPDATE SETTINGS
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE settings SET

        site_name = :site_name,
        site_email = :site_email,
        site_phone = :site_phone,
        site_logo = :site_logo,
        currency = :currency,

        paystack_public_key = :paystack_public_key,
        paystack_secret_key = :paystack_secret_key,

        flutterwave_public_key = :flutterwave_public_key,
        flutterwave_secret_key = :flutterwave_secret_key,

        paypal_client_id = :paypal_client_id,
        paypal_secret = :paypal_secret,

        seo_meta_title = :seo_meta_title,
        seo_meta_keywords = :seo_meta_keywords,
        seo_meta_description = :seo_meta_description

    WHERE id = :id
");

$update->execute([

    ':site_name' => $site_name,

    ':site_email' => $site_email,

    ':site_phone' => $site_phone,

    ':site_logo' => $site_logo,

    ':currency' => $currency,

    ':paystack_public_key' => $paystack_public_key,

    ':paystack_secret_key' => $paystack_secret_key,

    ':flutterwave_public_key' => $flutterwave_public_key,

    ':flutterwave_secret_key' => $flutterwave_secret_key,

    ':paypal_client_id' => $paypal_client_id,

    ':paypal_secret' => $paypal_secret,

    ':seo_meta_title' => $seo_meta_title,

    ':seo_meta_keywords' => $seo_meta_keywords,

    ':seo_meta_description' => $seo_meta_description,

    ':id' => $settings['id']

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Settings updated successfully.";

header("Location: settings");
exit;

?>