<?php
if (isset($_POST["email"])) {
    echo $_POST["email"];
}

?>
<section class="login_section">
    <form method="post" action="/nexora/public/login">
        <h1 class="login-h1">Login</h1>
        <div class="inputbox">
            <input type="email" name="email" required>
            <label for="">Email</label>
        </div>
        <div class="inputbox">
            <input type="password" name="password" required>
            <label for="">Password</label>
        </div>
        <div class="forget">

            <a href="#">Forget Password<br></a>
            <label for=""><input type="checkbox">Remember Me</label>        <!--there should be a sign in part-->
        </div>
        <a href = "private/home"><button>Log in</button></a> <!--todo <a> should be removed -->
        <div class="register">
            <p>Don't have an account? <a href="/nexora/public/signup">Register</a></p>
        </div>
    </form>
</section>

