<?php
session_start();
$errorMsg = "";
$successMsg = "";

if (isset($_POST["login"])) {

    include "config/db.php";

    $login = $_POST["login"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = ? OR registration_no = ?"
    );

    $stmt->execute([$login, $login]);

    $user = $stmt->fetch();
    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["email"] = $user["email"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["faculty"] = $user["faculty"];
        $_SESSION["registration_no"] = $user["registration_no"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] === "admin") {
            header("Location: /nexora/admin/dashboard");
        } else {
            header("Location: /nexora/student/home");
        }
        exit();
    } else {
        $errorMsg = "Wrong Email or Password.";
    }
}
?>
<section class="login_section">
    <form method="post" action="student/login">
        <h1 class="login-h1">Login</h1>

        <?php if ($errorMsg != "") {
            echo "<p class='login-message-error'>$errorMsg</p>";
        } ?>

        <div class="inputbox">
            <input id="login" type="text" name="login" required>
            <label for="login">Email Or Registration No.</label>
        </div>
        <div class="inputbox">
            <input id="password" type="password" name="password" required>
            <label for="password">Password</label>
        </div>
        <div class="forget">

            <a href="#">Forget Password<br></a>
            <label for=""><input type="checkbox">Remember Me</label> <!--there should be a sign in part-->
        </div>
        <button class="login-button">Log in</button>
        <div class="register">
            <p>Don't have an account? <a href="student/signup">Register</a></p>
        </div>
    </form>
</section>