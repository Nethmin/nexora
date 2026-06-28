<?php
    if(isset($_POST["email"])){
        echo $_POST["email"];
    }

?>

<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="css/login.css">
</head>

<body>
<section class="ribon">
    <img class="logo" src="images/Gemini_Generated_Image_djwkmgdjwkmgdjwk.png" alt="Logo of NEXORA">
    <h1>NEXORA - Student Support Platform</h1>

</section>
<section>
    <form method="post" action="/nexora/public/login">
        <h1>Login</h1>
        <div class="inputbox">
            <ion-icon name="mail-outline"></ion-icon>
            <input type="email" name="email" required>
            <label for="">Email</label>
        </div>
        <div class="inputbox">
            <ion-icon name="lock-closed-outline"></ion-icon>
            <input type="password" name="password" required>
            <label for="">Password</label>
        </div>
        <div class="forget">

            <a href="#">Forget Password<br></a>
            <label for=""><input type="checkbox">Remember Me</label>        <!--there should be a sign in part-->
        </div>
        <button>Log in</button>
        <div class="register">
            <p>Don't have an account? <a href="#">Register</a></p>
        </div>
    </form>
</section>
</body>
</html>

