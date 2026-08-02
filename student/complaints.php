<?php //  todo remove inline styles
$msg = "";
$err = "";

if(isset($_POST['complaint'])) {
    include "config/db.php";

    $reg = $_SESSION['registration_no'];
    $comp_text = $_POST['complaint'];

    try {
        $sql = "INSERT INTO complaints (registration_no, complaint) VALUES (:reg, :msg)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute(array(
            ':reg' => $reg,
            ':msg' => $comp_text
        ));

        $msg = "Your complaint has been submitted successfully!";
    } catch(PDOException $e) {
        $err = "Database Error: " . $e->getMessage();
    }
}
?>
<section class="content">
    <div>
        <h1>Add Your Complaints Or Suggestions</h1>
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
            <label for="complaint">Why should you receive this scholarship?</label>
            <textarea id="complaint" name="complaint" rows="10" placeholder="Tell us what you feel about our website..." required></textarea>
        </div>
        <div class="form-actions">
            <button type="reset" class="btn-reset">Reset</button>
            <button type="submit" class="btn-submit">Submit</button>
        </div>
    </form>
</section>

