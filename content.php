<?php 
	$page = strtolower(trim($_REQUEST['u']));
	if(file_exists("contents/".$page.".php")) { //If File Exist in contents folder
		include_once("contents/".$page.".php");
	}
	elseif(file_exists($page.".php")) { //if file exist in root folder
		include_once($page.".php");
	}
	elseif(file_exists("inc/".$page.".php")) { //If File Exist in Includes folder
		include_once("inc/".$page.".php");
	}
	elseif($page == "home" || $page == "") { //If File Exist in Includes folder
		include_once("index.php");
	}
	else { //If file does not exist
		include_once("index.php");
	}
?>