<?php include "config/db.php"; ?>
<section class="content-introduction">
    <div>
        <h1>Manage Students</h1>
        <p>List of all registered students in the Nexora system.</p>
    </div>
</section>

<section class="content">
    <div class="table-container">
        <table class="data-table">
            <thead>
            <tr>
                <th>Registration No.</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Faculty</th>
                <th>Registered On</th>
                <th class="text-center">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (isset($_POST['delete_user'])) {
                $delStmt = $pdo->prepare("DELETE FROM users WHERE registration_no = :reg AND role = 'student'");
                $delStmt->execute([':reg' => $_POST['delete_user']]);
                echo "<tr><td colspan='6'><p class='alert-success'>Student deleted successfully.</p></td></tr>";
            }

            $students = $pdo->query("SELECT * FROM users WHERE role = 'student' ORDER BY created_at DESC")->fetchAll();
            if (count($students) > 0) {
                foreach ($students as $s) {
                    $date = date('M d, Y', strtotime($s['created_at']));
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($s['registration_no']) . "</td>";
                    echo "<td>" . htmlspecialchars($s['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($s['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($s['faculty']) . "</td>";
                    echo "<td>" . $date . "</td>";
                    echo "<td class='text-center'>
                                <form method='POST' class='action-form' onsubmit='return confirm(\"Are you sure you want to delete this student?\");'>
                                    <input type='hidden' name='delete_user' value='" . htmlspecialchars($s['registration_no']) . "'>
                                    <button type='submit' class='btn-delete'>Delete</button>
                                </form>
                              </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center' style='padding: 20px;'>No students found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</section>
