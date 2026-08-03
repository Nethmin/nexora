<section class="ribbon">
    <nav class="navbar">
        <img class="logo" src="student/images/Gemini_Generated_Image_djwkmgdjwkmgdjwk.png" alt="Logo of NEXORA">
        <div class="dropdown">
            <a href="admin/dashboard">Dashboard</a>
            <div class="dropdown-content">
                <a href="#introduction">Introduction</a>
                <a href="#services">Our Services</a>
                <a href="Home 3">Home 3</a>
            </div>
        </div>
<!--        <div class="dropdown">-->
<!--            <a href="admin/scholarships">Scholarships</a>-->
<!--            <div class="dropdown-content">-->
<!--                <a href="#">New requests</a>-->
<!--                <a href="#">Pending</a>-->
<!--                <a href="#">Approved</a>-->
<!--                <a href="#">Rejected</a>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="dropdown">-->
<!--            <a href="admin/health">Health</a>-->
<!--            <div class="dropdown-content">-->
<!--                <a href="#">Channeling</a>-->
<!--                <a href="#">Counselling</a>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="dropdown">-->
<!--            <a href="admin/resources">Resource Hub</a>-->
<!--            <div class="dropdown-content">-->
<!--                <a href="#">Request</a>-->
<!--                <a href="#">Donate</a>-->
<!--                <a href="#">Lend</a>-->
<!--            </div>-->
<!--        </div>-->
        <div>
            <a href="admin/student_info">Student Info</a>
        </div>
        <div>
            <a href="admin/admin_info">Admin Info</a>
        </div>
        <div>
            <a href="admin/complaints">Complaints</a>                <!--login should be in the right corner-->
        </div>
        <div>
            <a href="admin/help">Help</a>
        </div>
        <div>
            <a href="student/logout">Log Out</a>                <!--login should be in the right corner-->
        </div>

    </nav>
</section>

<?php
global $url_arr;
//$url_arr = array_splice($url_arr, 2);
switch ($url_arr[2]) {
    case "dashboard":
        include "dashboard.php";
        break;
    case "student_info":
        include "student_info.php";
        break;
    case "admin_info":
        include "admin_info.php";
        break;
    case "help":
        include "help.php";
        break;
    case "complaints":
        include "complaints.php";
        break;
//    case "scholarships":
//        include "scholarships.php";
//        break;
//    case "health":
//        include "health.php";
//        break;
//    case "resources":
//        include "resources.php";
//        break;
    default:
        include "components/_404.php";
        break;
}

switch ($url_arr[0]) {
    case "login":
    case "signup":
        break;
    default:
        include "components/footer.php";
        break;
}