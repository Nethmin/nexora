<?php
session_start();
$_SESSION=[];
session_destroy();
header("Location: /nexora2/student/login");
exit();