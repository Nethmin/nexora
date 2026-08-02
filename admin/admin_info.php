<?php
include "config/db.php";
$msg = "";
$err = "";

// Handle add admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $reg = $_POST['registration_no'];
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Check if exists
    $check = $pdo->prepare("SELECT registration_no FROM users WHERE email = ? OR registration_no = ?");
    $check->execute([$email, $reg]);
    if ($check->fetch()) {
        $err = "An admin/student with this email or ID already exists.";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (registration_no, full_name, email, faculty, password, role) VALUES (?, ?, ?, 'Admin Staff', ?, 'admin')");
        if($stmt->execute([$reg, $name, $email, $hash])) {
            $msg = "New admin added successfully!";
        } else {
            $err = "Failed to add admin.";
        }
    }
}

// Handle delete admin
if (isset($_POST['delete_user'])) {
    if ($_POST['delete_user'] === 'uoc') {
        $err = "Cannot delete the default root admin (uoc).";
    } else if ($_POST['delete_user'] === $_SESSION['user_reg']) {
        $err = "You cannot delete yourself.";
    } else {
        $delStmt = $pdo->prepare("DELETE FROM users WHERE registration_no = :reg AND role = 'admin'");
        $delStmt->execute([':reg' => $_POST['delete_user']]);
        $msg = "Admin deleted successfully.";
    }
}
?>

<section class="content-introduction">
    <div>
        <h1>Manage Administrators</h1>
        <p>Add new admins or manage existing administrative accounts.</p>
    </div>
</section>

<?php if($msg): ?>
    <section class="content" style="margin-bottom: 0;">
        <p class="alert-success"><?php echo $msg; ?></p>
    </section>
<?php endif; ?>
<?php if($err): ?>
    <section class="content" style="margin-bottom: 0;">
        <p class="alert-error"><?php echo $err; ?></p>
    </section>
<?php endif; ?>

<!-- Add Admin Form -->
<section class="content">
    <div style="width: 100%;">
        <h2 style="margin-bottom: 15px;">Add New Admin</h2>
        <form method="POST" class="form-grid-2">
            <input type="hidden" name="add_admin" value="1">
            <div class="form-group-col">
                <label>Admin ID / Username</label>
                <input type="text" name="registration_no" required>
            </div>
            <div class="form-group-col">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group-col">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group-col">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="span-2">
                <button type="submit" class="btn-success">Create Admin Account</button>
            </div>
        </form>
    </div>
</section>

<!-- Admin List -->
<section class="content">
    <div class="table-container">
        <h2 style="margin-bottom: 15px;">Registered Admins</h2>
        <table class="data-table">
            <thead>
            <tr>
                <th>ID / Username</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Registered On</th>
                <th class="text-center">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $admins = $pdo->query("SELECT * FROM users WHERE role = 'admin' ORDER BY created_at ASC")->fetchAll();
            if (count($admins) > 0) {
                foreach ($admins as $a) {
                    $date = date('M d, Y', strtotime($a['created_at']));
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($a['registration_no']) . "</td>";
                    echo "<td>" . htmlspecialchars($a['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($a['email']) . "</td>";
                    echo "<td>" . $date . "</td>";
                    echo "<td class='text-center'>";

                    // Prevent deletion of 'uoc' user and self
                    if (strtolower($a['registration_no']) !== 'uoc' && $a['registration_no'] !== $_SESSION['user_reg']) {
                        echo "<form method='POST' class='action-form' onsubmit='return confirm(\"Are you sure you want to delete this admin?\");'>
                                    <input type='hidden' name='delete_user' value='" . htmlspecialchars($a['registration_no']) . "'>
                                    <button type='submit' class='btn-delete'>Delete</button>
                                  </form>";
                    } else {
                        echo "<span class='protected-text'>Protected</span>";
                    }
                    echo "</td></tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center' style='padding: 20px;'>No admins found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</section>