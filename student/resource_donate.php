<?php
$message = "";
$messageClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include "config/db.php";
    
    $regNo = $_SESSION['registration_no'] ?? '';
    
    $resourceName = trim($_POST["resource_name"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $itemCondition = trim($_POST["item_condition"] ?? "");
    $quantity = (int) ($_POST["quantity"] ?? 0);
    $description = trim($_POST["description"] ?? "");

    if ($regNo === "" || $resourceName === "" || $category === "" || $itemCondition === "") {
        $message = "Please complete all required fields.";
        $messageClass = "error-message";
    } elseif ($quantity < 1) {
        $message = "Quantity must be at least 1.";
        $messageClass = "error-message";
    } else {
        try {
            $sql = "INSERT INTO resource_donations (registration_no, resource_name, category, item_condition, quantity, description) VALUES (:reg, :rname, :cat, :cond, :qty, :desc)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':reg' => $regNo,
                ':rname' => $resourceName,
                ':cat' => $category,
                ':cond' => $itemCondition,
                ':qty' => $quantity,
                ':desc' => $description
            ]);
            $message = "Thank you! Your donation details were submitted successfully.";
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
        <h1>Donate a Resource</h1>
        <p>Donate useful academic materials to support another student. Your contribution helps build a collaborative learning community.</p>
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
            <input type="text" id="resource_name" name="resource_name" placeholder="Example: Scientific Calculator" required>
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
            <label for="item_condition">Condition</label>
            <select id="item_condition" name="item_condition" required>
                <option value="" disabled selected>Select condition</option>
                <option value="Excellent">Excellent</option>
                <option value="Good">Good</option>
                <option value="Fair">Fair</option>
            </select>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="1" value="1" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" placeholder="Enter additional information about the resource..." required></textarea>
        </div>

        <div class="form-actions">
            <button type="reset" class="btn-reset">Reset</button>
            <button type="submit" class="btn-submit">Submit Donation</button>
        </div>
    </form>
</section>
