<?php
session_start();
$_SESSION=[];
session_destroy();
header("Location: /nexora2/student/login2"); //todo should be login
exit();