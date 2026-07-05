<section class="ribbon">
    <nav class="navbar">
        <img class="logo" src="public/images/Gemini_Generated_Image_djwkmgdjwkmgdjwk.png" alt="Logo of NEXORA">
        <div class="dropdown">
            <a href="private/home">Home</a>
            <div class="dropdown-content">
                <a href="#introduction">Introduction</a>
                <a href="#services">Our Services</a>
                <a href="Home 3">Home 3</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="private/scholarships">Scholarships</a>
            <div class="dropdown-content">
                <a href="#">Scholarship 1</a>
                <a href="#">Scholarship 2</a>
                <a href="#">Scholarship 3</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="private/health">Health</a>
            <div class="dropdown-content">
                <a href="#">Channeling</a>
                <a href="#">Counselling</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="private/resources">Resource Hub</a>
            <div class="dropdown-content">
                <a href="#">Request</a>
                <a href="#">Donate</a>
                <a href="#">Lend</a>
            </div>
        </div>
        <div>
            <a href="private/about">About</a>                <!--about is at the bottom-->
        </div>
        <div>
            <a href="private/help">Help</a>
        </div>
        <div>
            <a href="public/login">Log in</a>                <!--login should be in the right corner-->
        </div>
    </nav>
</section>


<?php
global $url_arr;
switch ($url_arr[1]) {
    case "home":
        include("home.php");
        break;
    case "help":
        include("help.php");
        break;
    case "resources":
        include("resources.php");
        break;
    case "health":
        include("health.php");
        break;
    case "complaints.php":
        include("complaints.php");
        break;
    case "scholarships":
        include("scholarships.php");
        break;
    case "login":
        include "public/login.php";
        break;
    default:
        include("components/_404.php");
        break;
}
switch ($url_arr[1]) {
    case "login":
    case "signup":
        break;
    default:
        include "components/footer.php";
        break;
}
