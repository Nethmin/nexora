<?php
$message = "";
$messageClass = "";

$selectedResource = trim($_GET["resource"] ?? "");
$resourceId = trim($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include "config/db.php";
    
    $regNo = $_SESSION['registration_no'] ?? '';
    
    $resourceId = (int) ($_POST["resource_id"] ?? 0);
    $quantity = (int) ($_POST["quantity"] ?? 0);
    $pickupDate = trim($_POST["pickup_date"] ?? "");
    $pickupTime = trim($_POST["pickup_time"] ?? "");

    if ($regNo === "" || $resourceId === 0 || $pickupDate === "" || $pickupTime === "") {
        $message = "Please complete all required fields.";
        $messageClass = "error-message";
    } elseif ($quantity < 1) {
        $message = "Quantity must be at least 1.";
        $messageClass = "error-message";
    } elseif ($pickupDate < date("Y-m-d")) {
        $message = "The pickup date cannot be in the past.";
        $messageClass = "error-message";
    } else {
        try {
            $sql = "INSERT INTO resource_requests (registration_no, resource_id, quantity, pickup_date, pickup_time) VALUES (:reg, :rid, :qty, :pdate, :ptime)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':reg' => $regNo,
                ':rid' => $resourceId,
                ':qty' => $quantity,
                ':pdate' => $pickupDate,
                ':ptime' => $pickupTime
            ]);
            $message = "Your resource request was submitted successfully!";
            $messageClass = "success-message";
        } catch (PDOException $e) {
            $message = "Database Error: " . $e->getMessage();
            $messageClass = "error-message";
        }
    }
}
?>

<section class="content-introduction">
    <div>
        <h1>Request a Resource</h1>
        <p>Select the resource you need and specify when you would like to pick it up. Your request will be processed shortly.</p>
    </div>
</section>

<?php if ($message !== ""): ?>
    <section class="content">
        <div>
            <p style="color: <?php echo strpos($messageClass, 'success') !== false ? 'green' : 'red'; ?>; font-weight: 600;"><?php echo $message; ?></p>
        </div>
    </section>
<?php endif; ?>

<section class="content scholarship-form-section">
    <form class="scholarship-form" method="POST" action="">
        <div class="form-group">
            <label for="resource_id">Resource</label>
            <select id="resource_id" name="resource_id" required>
                <option value="" disabled <?php echo empty($resourceId) ? 'selected' : ''; ?>>Select a resource</option>
                <?php
                include_once "config/db.php";
                $resStmt = $pdo->query("SELECT id, name FROM resources WHERE quantity > 0");
                while ($row = $resStmt->fetch(PDO::FETCH_ASSOC)) {
                    $selected = ($resourceId == $row['id'] || $selectedResource == $row['name']) ? "selected" : "";
                    echo "<option value='{$row['id']}' {$selected}>" . htmlspecialchars($row['name']) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="1" value="1" required>
        </div>

        <div class="form-group">
            <label for="pickup_date">Pickup Date</label>
            <input type="date" id="pickup_date" name="pickup_date" min="<?php echo date("Y-m-d"); ?>" required>
        </div>

        <div class="form-group">
            <label for="pickup_time">Pickup Time</label>
            <input type="time" id="pickup_time" name="pickup_time" min="08:00" max="16:00" required>
        </div>

        <div class="form-actions">
            <button type="reset" class="btn-reset">Reset</button>
            <button type="submit" class="btn-submit">Submit Request</button>
        </div>
    </form>
</section>
