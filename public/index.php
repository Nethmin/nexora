<?php
global $url_arr;
$url_arr = array_splice($url_arr, 1);
switch ($url_arr[0]) {
    case "login":
        include("login.php");
        break;
    case "signup":
        include("signup.php");
        break;
    default:
        include("_404.php");
        break;
}
?>