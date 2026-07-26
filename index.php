<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nexora</title>
    <base href="/nexora/">
    <link rel="stylesheet" href="/nexora/style.css">
</head>
<body>
<?php
//$url = $_SERVER["REQUEST_URI"];
//$url_arr = array_slice((explode("/", $url)), 2);
//include((explode("/", $url)[2] == "public") ? "public/index.php" : "private/index.php");
//?>
<!--todo show ayya-->
<?php
$url = $_SERVER["REQUEST_URI"];
$url_arr = array_slice((explode("/", $url)), 2);

$parts = explode("/", $url);
$section = isset($parts[2]) ? $parts[2] : '';

include(
$section == "admin" ? "admin/index.php" :
        ($section == "public" ? "public/index.php" : "private/index.php")
);
?>
</body>
</html>