<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nexora</title>
    <base href="/nexora2/">
    <link rel="stylesheet" href="/nexora2/style.css">
</head>
<body>
<?php
$url = $_SERVER["REQUEST_URI"];
$url_arr = array_slice((explode("/", $url)), 1);
include(
$url_arr[1] == "admin" ? "admin/index.php" : "student/index.php");
?>

</body>
</html>