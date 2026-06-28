<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nexora</title>
    <meta name="base" content="/nexora">
    <link rel="stylesheet" href="/nexora/style.css">
</head>
<body>
<?php
$url = $_SERVER["REQUEST_URI"];
$url_arr = array_slice((explode("/", $url)),2);
include((explode("/", $url)[2] == "public") ? "public/index.php" : "private/index.php");
?>
</body>
</html>