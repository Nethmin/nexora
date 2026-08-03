<?php
$errorMsg = "";
$successMsg = "";  /*todo success go to login*/

if (isset($_POST['email'])) {
    include "config/db.php";

    $full_name = $_POST['full_name'];
    $regNo = $_POST['registration_no'];
    $email = $_POST['email'];
    $faculty = $_POST['faculty'];
    $password = $_POST['password'];
    $rePassword = $_POST['recheck_password'];

    if ($password != $rePassword) {
        $errMsg = "Password did not match";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR registration_no = ?");
            $stmt->execute([$email, $regNo]);
            $exists = $stmt->fetch();

            if ($exists) {
                $errorMsg = "Email or Registration Number is already registered. Please log in.";
            } else {
              $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = "INSERT INTO users ( registration_no, full_name, email, faculty, password) VALUES (?, ?, ?, ?, ?)";
                $stmt2 = $pdo->prepare($insert);
                $stmt2->execute([$regNo, $full_name, $email, $faculty, $hash]);
                $successMsg = "Registration Successful! You can now log in.";
            }
        } catch (PDOException $e) {
            $errorMsg = "Database error occurred.";
         echo $e->getMessage();
        }
    }
}
?>
<section class="login-section">
    <form method="post" action="student/signup">
        <h1 class="login-h1">Register</h1>

        <?php if ($errorMsg != "") {
            echo "<p class='login-message-error'>$errorMsg</p>";
        } ?>
        <?php if ($successMsg != "") {
            echo "<p class='login-message-success'>$successMsg</p>";
        } ?>                                                                <!--todo remove signup page success-->

        <div class="inputbox">
            <input type="text" id="full_name" name="full_name" required>
            <label for="full_name">Full Name</label>
        </div>
        <div class="inputbox">
            <input type="text" id="registration_no" name="registration_no" required>
            <label for="registration_no">Registration No.</label>
        </div>
        <div class="inputbox">
            <input type="email" id="email" name="email" required>
            <label for="email">Email</label>
        </div>
        <div class="inputbox inputbox-select">
            <select id="faculty" name="faculty" required>
                <option value="" disabled selected>Select your faculty</option>
                <option value="UCSC">University of Colombo School of Computing</option>
                <option value="FOS">Faculty of Science</option>
                <option value="FMF">Faculty of Management and Finance</option>
                <option value="Law">Faculty of Law</option>
                <option value="Arts">Faculty of Arts</option>
            </select>
<!--            <label for="faculty">Faculty</label>-->
        </div>
        <div class="inputbox">
            <input id="password" type="password" name="password" required>
            <label for="password">Password</label>
        </div>
        <div class="inputbox" style="margin-bottom: 25px;">
            <input type="password" id="recheck_password" name="recheck_password" required>
            <label for="recheck_password">Re-enter Password</label>
        </div>
        <button type="submit" class="login-button">Sign Up</button>
        <div class="register" style="text-align: center; margin-top: 15px;">
            <p>Already have an account? <a href="student/login">Login</a></p> <!--todo add CSS-->
        </div>
    </form>
</section>
