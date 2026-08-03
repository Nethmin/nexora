<?php
session_start();
$_SESSION=[];
session_destroy();
header("Location: /nexora/student/login");
exit();