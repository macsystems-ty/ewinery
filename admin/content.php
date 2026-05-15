<?php

$page = isset($_GET['u'])
    ? strtolower(trim($_GET['u']))
    : 'home';

/*
|--------------------------------------------------------------------------
| SECURITY FILTER
|--------------------------------------------------------------------------
*/

$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);

/*
|--------------------------------------------------------------------------
| CONTENT ROUTING
|--------------------------------------------------------------------------
*/

if ($page === "" || $page === "home") {

    include_once("index.php");

}

elseif(file_exists("contents/".$page.".php")) {

    include_once("contents/".$page.".php");

}

elseif(file_exists($page.".php")) {

    include_once($page.".php");

}

elseif(file_exists("inc/".$page.".php")) {

    include_once("inc/".$page.".php");

}

else {

    include_once("404.php");

}

?>