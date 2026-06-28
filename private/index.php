<?php
global $url_arr;
include 'components/header.php';
switch ($url_arr[0]) {
    case "home":
        include("home.php");
        break;
    case "help":
        include("help.php");
        break;
    case "resource.php":
        include("resource.php");
        break;
    case "health":
        include("health.php");
        break;
    case "complaints.php":
        include("complaints.php");
        break;
    case "schol":
        include("schol.php");
        break;
    default:
        include("_404.php");
        break;
}
?>