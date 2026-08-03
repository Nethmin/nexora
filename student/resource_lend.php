<?php
$message = "";
$messageClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include "config/db.php";
    
    $regNo = $_SESSION['registration_no'] ?? '';
    
    $resourceName = trim($_POST["resource_name"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $availableFrom = trim($_POST["available_from"] ?? "");
    $availableUntil = trim($_POST["available_until"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($regNo === "" || $resourceName === "" || $category === "" || $availableFrom === "" || $availableUntil === "") {
        $message = "Please complete all required fields.";
        $messageClass = "error-message";
    } elseif ($availableUntil < $availableFrom) {
        $message = "The end date cannot be before the starting date.";
        $messageClass = "error-message";
    } else {
        try {
            $sql = "INSERT INTO resource_lends (registration_no, resource_name, category, available_from, available_until, description) VALUES (:reg, :rname, :cat, :from, :until, :desc)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':reg' => $regNo,
                ':rname' => $resourceName,
                ':cat' => $category,
                ':from' => $availableFrom,
                ':until' => $availableUntil,
                ':desc' => $description
            ]);
            $message = "Your lending offer was submitted successfully.";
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
        <h1>Lend a Resource</h1>
        <p>Temporarily lend an academic resource to another student. You can specify the exact dates you are willing to part with the item.</p>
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
            <label for="resource_name">Resource Name</label>
            <input type="text" id="resource_name" name="resource_name" placeholder="Example: T-Square" required>
        </div>

        <div class="form-group">
            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="" disabled selected>Select a category</option>
                <option value="Books">Books</option>
                <option value="Calculators">Calculators</option>
                <option value="Electronics">Electronics</option>
                <option value="Equipment">Equipment</option>
                <option value="Stationery">Stationery</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label for="available_from">Available From</label>
            <input type="date" id="available_from" name="available_from" min="<?php echo date("Y-m-d"); ?>" required>
        </div>

        <div class="form-group">
            <label for="available_until">Available Until</label>
            <input type="date" id="available_until" name="available_until" min="<?php echo date("Y-m-d"); ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description & Conditions</label>
            <textarea id="description" name="description" rows="4" placeholder="Describe the resource and any conditions for lending it out..." required></textarea>
        </div>

        <div class="form-actions">
            <button type="reset" class="btn-reset">Reset</button>
            <button type="submit" class="btn-submit">Submit Lending Offer</button>
        </div>
    </form>
</section>
