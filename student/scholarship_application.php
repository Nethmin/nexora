<?php //  todo remove inline styles
$msg = "";
$err = "";

if(isset($_POST['phone'])) {
    include "config/db.php";

    $reg = $_SESSION['registration_no'];

    $phone = $_POST['phone'];
    $schol = $_POST['scholarship'];
    $address = $_POST['address'];
    $income = $_POST['annual_income'];
    $msg_txt = $_POST['message'];

    try {
        $sql = "INSERT INTO scholarship_applications (registration_no, scholarship, phone, address, annual_income, message) VALUES (:reg, :schol, :phn, :addr, :inc, :msg)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute(array(
            ':reg' => $reg,
            ':schol' => $schol,
            ':phn' => $phone,
            ':addr' => $address,
            ':inc' => $income,
            ':msg' => $msg_txt
        ));

        $msg = "Your scholarship application has been submitted successfully!";
    } catch(PDOException $e) {
        $err = "Database Error: " . $e->getMessage();
    }
}
?>
<section class="content">
    <div>
        <h1>Application for Scholarships</h1>
        <p>Please fill out the following form to apply for a scholarship.</p>
    </div>
</section>

<?php if ($msg != ""): ?>
    <section class="content">
        <div>
            <p style="color: green; font-weight: 600;"><?php echo $msg; ?></p>
        </div>
    </section>
<?php endif; ?>

<?php if ($err != ""): ?>
    <section class="content">
        <div>
            <p style="color: red; font-weight: 600;"><?php echo $err; ?></p>
        </div>
    </section>
<?php endif; ?>

<section class="content scholarship-form-section">
    <form class="scholarship-form" method="POST" action="">
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" value="<?php echo htmlspecialchars(isset($_SESSION['full_name'])? $_SESSION['full_name']: '') ?>" readonly style="background-color: #f5f5f5; color: #555;">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" value="<?php echo htmlspecialchars(isset($_SESSION['email'])? $_SESSION['email']: '') ?>" readonly style="background-color: #f5f5f5; color: #555;">
        </div>
        <div class="form-group">
            <label for="registration_no">Student Registration Number</label>
            <input type="text" id="registration_no" value="<?php echo htmlspecialchars(isset($_SESSION['registration_no'])? $_SESSION['registration_no']: '') ?>" readonly style="background-color: #f5f5f5; color: #555;">
        </div>
        <div class="form-group">
            <label for="faculty">Faculty</label>
            <input type="text" id="faculty" value="<?php echo htmlspecialchars(isset($_SESSION['faculty'])? $_SESSION['faculty']: '') ?>" readonly style="background-color: #f5f5f5; color: #555;">
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
        </div>
        <div class="form-group">
            <label for="scholarship">Scholarship Applying For</label>
            <select id="scholarship" name="scholarship" required>
                <option value="" disabled selected>Select a scholarship</option>
                <option value="Batch1974">Colombo Science Faculty Batch 1974 Scholarship</option>
                <option value="ProfJoseph">CUFSAA Prof. V. Joseph Memorial Bursary</option>
                <option value="CUFSAA-NA">CUFSAA-NA Honours Degree Bursaries</option>
            </select>
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="3" placeholder="Enter your address" required></textarea>
        </div>

        <div class="form-group">
            <label for="annual_income">Annual Family Income (Rs.)</label>
            <input type="number" id="annual_income" name="annual_income" placeholder="Enter your annual family income" min="0" required>
        </div>

        <div class="form-group">
            <label for="message">Why should you receive this scholarship?</label>
            <textarea id="message" name="message" rows="5" placeholder="Tell us about yourself and why you deserve this scholarship..." required></textarea>
        </div>

        <div class="form-actions">
            <button type="reset" class="btn-reset">Reset</button>
            <button type="submit" class="btn-submit">Submit Application</button>
        </div>
    </form>
</section>
