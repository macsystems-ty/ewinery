<?php

require_once "inc/auth.php";
require_once "../inc/connect.php";

/*
|--------------------------------------------------------------------------
| VALIDATE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: customers");
    exit;

}

/*
|--------------------------------------------------------------------------
| INPUTS
|--------------------------------------------------------------------------
*/

$customer_id = $_POST['customer_id'] ?? '';

$account_status = trim($_POST['account_status'] ?? 'Active');

$email_verified = (int)($_POST['email_verified'] ?? 0);

$sms_verified = (int)($_POST['sms_verified'] ?? 0);

/*
|--------------------------------------------------------------------------
| VALIDATE
|--------------------------------------------------------------------------
*/

if(empty($customer_id)){

    $_SESSION['error'] = "Invalid customer.";

    header("Location: customers");
    exit;

}

/*
|--------------------------------------------------------------------------
| UPDATE CUSTOMER
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE customers SET

        account_status = :account_status,
        email_verified = :email_verified,
        sms_verified = :sms_verified

    WHERE id = :id
");

$update->execute([

    ':account_status' => $account_status,

    ':email_verified' => $email_verified,

    ':sms_verified' => $sms_verified,

    ':id' => $customer_id

]);

/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

$_SESSION['success'] = "Customer updated successfully.";

header("Location: view-customer?id=".$customer_id);
exit;

?>