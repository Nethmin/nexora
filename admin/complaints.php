<?php
include "config/db.php";
$msg = "";
$err = "";
?>
<section class="content">
    <div class="table-container">
        <h2 style="margin-bottom: 15px;">Complaints and Suggestions</h2>
        <table class="data-table">
            <thead>
            <tr>
                <th>ID / Username</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>submitted On</th>
                <th class="text-center">complaint/suggestion</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $stmt = $pdo->query( "SELECT c.*, u.full_name, u.email From complaints c Join users u ON c.registration_no = u.registration_no");  /*todo see whether shortcuts are suitable*/
            $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (count($complaints) > 0) {
                foreach ($complaints as $c) {
                    $date = date('M d, Y', strtotime($c['created_at']));
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($c['registration_no']) . "</td>";
                    echo "<td>" . htmlspecialchars($c['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($c['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($c['submitted_at']) . "</td>";
                    echo "<td>" . htmlspecialchars($c['complaint']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center' style='padding: 20px;'>No complaints found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</section>
