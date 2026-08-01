<?php
$errorMsg = "";
$successMsg = "";

if (isset($_POST["email"])) {

    include "config/db.php";

    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE email = ?");

    $stmt->execute([$email]);

    $storedHash = $stmt->fetchColumn();

    if ($storedHash === false) {
        $errorMsg = "Wrong Email or Password.";
    } elseif (password_verify($password, $storedHash)) {
        $stmt4 = $pdo->prepare("SELECT role FROM users WHERE email = ?");
        $stmt4->execute([$email]);
        $loginRole = $stmt4->fetchColumn();
        $successMsg = "Login Successful.";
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
        <?php if ($successMsg != "") {
            if ($loginRole == "student") {
                header("Location: /nexora2/student/home");
            } else {
                header("Location: /nexora2/admin/dashboard");
            }
            exit();
        }
        ?>

        <div class="inputbox">
            <input id="email" type="email" name="email" required>
            <label for="email">Email Address</label>
        </div>
        <!--        <div class="inputbox">-->
        <!--            <input id="registration_no" type="text" name="registration_no" required>-->
        <!--            <label for="registration_no">Registration Number</label>-->
        <!--        </div>-->
        <div class="inputbox">
            <input id="password" type="password" name="password" required>
            <label for="password">Password</label>
        </div>
        <div class="forget">

            <a href="#">Forget Password<br></a>
            <label for=""><input type="checkbox">Remember Me</label>        <!--there should be a sign in part-->
        </div>
        <button>Log in</button>
        <div class="register">
            <p>Don't have an account? <a href="student/signup">Register</a></p>
        </div>
    </form>
</section>

