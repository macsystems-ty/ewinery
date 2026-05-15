<?php

// CLEAN INPUT
function clean($data) {
    return htmlspecialchars(trim($data));
}

// REDIRECT
function redirect($url) {
    header("Location: $url");
    exit;
}

// GENERATE RANDOM STRING
function generateToken($length = 32) {

    return bin2hex(random_bytes($length / 2));

}

// FORMAT PRICE
function money($amount) {

    return "₦" . number_format($amount, 2);

}

// CHECK IF ADMIN LOGGED IN
function adminLoggedIn() {

    return isset($_SESSION['admin_id']);

}

// ESCAPE OUTPUT
function e($string) {

    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');

}

?>