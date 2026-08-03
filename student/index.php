<section class="ribbon">
    <nav class="navbar">
        <img class="logo" src="student/images/Gemini_Generated_Image_djwkmgdjwkmgdjwk.png" alt="Logo of NEXORA">
        <div class="dropdown">
            <a href="student/home">Home</a>
            <div class="dropdown-content">
                <a href="#introduction">Introduction</a>
                <a href="#services">Our Services</a>
                <a href="Home 3">Home 3</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="student/scholarships">Scholarships</a>
            <div class="dropdown-content">
                <a href="#">Scholarship 1</a>
                <a href="#">Scholarship 2</a>
                <a href="#">Scholarship 3</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="student/health">Health</a>
            <div class="dropdown-content">
                <a href="#">Channeling</a>
                <a href="#">Counselling</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="student/resources">Resource Hub</a>
            <div class="dropdown-content">
                <a href="student/resource_request">Request</a>
                <a href="student/resource_donate">Donate</a>
                <a href="student/resource_lend">Lend</a>
            </div>
        </div>

        <div>
            <a href="student/about">About</a>                <!--about is at the bottom-->
        </div>
        <div>
            <a href="student/help">Help</a>
        </div>
        <?php
        session_start();
        if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
            ?>
            <div>
                <a href="student/login">Log in</a>                <!--login should be in the right corner-->
            </div>
            <?php
        } else { ?>
            <div>
                <a href="student/dashboard">Dashboard</a>
            </div>
            <div>
                <a href="student/logout">Log Out</a>                <!--login should be in the right corner-->
            </div>
            <div>
                <a href="student/complaints">Complaints</a>                <!--login should be in the right corner-->
            </div>
            <?php
        }
        ?>

    </nav>
</section>


<?php
global $url_arr;
switch ($url_arr[2]) {
    case "home":
        include "home.php";
        break;
    case "login":
        include "login.php";
        break;
    case "logout":
        include "logout.php";
        break;
    case "signup":
        include "signup.php";
        break;
    case "help":
        include "help.php";
        break;
    case "about":  /*todo remove if possible*/
        include "about.php";
        break;
    case "scholarships":
        include "scholarships.php";
        break;
    case "scholarship_application":
        include "scholarship_application.php";
        break;
    case "health":
        include "health.php";
        break;
    case "health_request":
        include "health_request.php";
        break;
    case "health_slot":
        include "health_slot.php";
        break;
    case "resources":
        include "resources.php";
        break;
    case "resource_request":
        include "resource_request.php";
        break;
    case "resource_donate":
        include "resource_donate.php";
        break;
    case "resource_lend":
        include "resource_lend.php";
        break;
    case "dashboard":
        include "dashboard.php";
        break;
    case "complaints":
        include "complaints.php";
        break;
    default:
        include "components/_404.php";
        break;
}

//global $url_arr;
//$url_arr = array_splice($url_arr, 1);
//
switch ($url_arr[2]) {
    case "login":
    case "signup":
        break;
    default:
        include "components/footer.php";
        break;
}

