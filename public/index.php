<section class="ribbon">
    <nav class="navbar">
        <img class="logo" src="public/images/Gemini_Generated_Image_djwkmgdjwkmgdjwk.png" alt="Logo of NEXORA">
        <div class="dropdown">
            <a href="public/home">Home</a>
            <div class="dropdown-content">
                <a href="#introduction">Introduction</a>
                <a href="#services">Our Services</a>
                <a href="Home 3">Home 3</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="public/scholarships">Scholarships</a>
            <div class="dropdown-content">
                <a href="#">Scholarship 1</a>
                <a href="#">Scholarship 2</a>
                <a href="#">Scholarship 3</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="public/health">Health</a>
            <div class="dropdown-content">
                <a href="#">Channeling</a>
                <a href="#">Counselling</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="public/resources">Resource Hub</a>
            <div class="dropdown-content">
                <a href="#">Request</a>
                <a href="#">Donate</a>
                <a href="#">Lend</a>
            </div>
        </div>
        <div>
            <a href="public/about">About</a>                <!--about is at the bottom-->
        </div>
        <div>
            <a href="public/help">Help</a>
        </div>
        <div>
            <a href="public/login">Log in</a>                <!--login should be in the right corner-->
        </div>
    </nav>
</section>



<?php
global $url_arr;
$url_arr = array("home", "login", "signup","help","about","scholarships","health","resources");
$url_arr = array_splice($url_arr, 1);
switch ($url_arr[0]) {
    case "home":
        include "home.php";
        break;
    case "login":
        include "login.php";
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
    case "health":
        include "health.php";
        break;
    case "resources":
        include "resources.php";
        break;
    default:
        include "components/_404.php";
        break;
}

//global $url_arr;
//$url_arr = array_splice($url_arr, 1);
//
switch ($url_arr[0]) {
    case "login":
    case "signup":
        break;
    default:
        include "components/footer.php";
        break;
}
