<?php   //todo disable already booked sessions
$msg = "";
$err = "";

if(isset($_POST['service_type'])) {
    include "config/db.php";

    $reg = $_SESSION['registration_no'];

    $service_type = $_POST['service_type'];
    $reason = $_POST['reason'];
    $pref_date = $_POST['preferred_date'];
    $pref_time = $_POST['preferred_time'];

    try {
        $sql = "INSERT INTO health_requests (registration_no, service_type, reason, preferred_date, preferred_time) VALUES (:reg, :st, :rs, :pd, :pt)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute(array(
            ':reg' => $reg,
            ':st' => $service_type,
            ':rs' => $reason,
            ':pd' => $pref_date,
            ':pt' => $pref_time
        ));

        $msg = "Your appointment request has been submitted successfully!";
    } catch(PDOException $e) {
        $err = "Database Error: " . $e->getMessage();
    }
}
?>
<section class="content">
    <div>
        <h1>Book a Health Appointment</h1>
        <p>Select your required service and preferred time slot. Our team will review and confirm your appointment.</p>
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
            <input type="text" id="full_name" value="<?= htmlspecialchars(isset($_SESSION['full_name']) ? $_SESSION['full_name']:'') ?>" readonly style="background-color: #f5f5f5; color: #555;">
        </div>
        <div class="form-group">
            <label for="registration_no">Student Registration Number</label>
            <input type="text" id="registration_no" value="<?= htmlspecialchars(isset($_SESSION['registration_no']) ? $_SESSION['registration_no']:'') ?>" readonly style="background-color: #f5f5f5; color: #555;">
        </div>
        <div class="form-group">
            <label for="service_type">Service Required</label>
            <select id="service_type" name="service_type" required>
                <option value="" disabled selected>Select service</option>
                <option value="Channeling">Medical Channeling (Doctor)</option>
                <option value="Counselling">Mental Health Counselling</option>
            </select>
        </div>
        <div class="form-group">
            <label for="preferred_date">Preferred Date</label>
            <input type="date" id="preferred_date" name="preferred_date" required min="<?= date('Y-m-d') ?>">
        </div>
        <div class="form-group">
            <label for="preferred_time">Preferred Time Slot</label>
            <select id="preferred_time" name="preferred_time" required>
                <option value="" disabled selected>Select time slot</option>
                <option value="Morning">Morning (8:00 AM - 12:00 PM)</option>
                <option value="Afternoon">Afternoon (1:00 PM - 4:00 PM)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="reason">Reason for Appointment</label>
            <textarea id="reason" name="reason" rows="4" placeholder="Briefly describe your symptoms or reason for visit..." required></textarea>
        </div>

        <div class="form-actions">
            <button type="reset" class="btn-reset">Reset</button>
            <button type="submit" class="btn-submit">Book Appointment</button>
        </div>
    </form>
</section>
