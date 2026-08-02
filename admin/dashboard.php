<!--todo remove inline styles-->
<section class="content-introduction">
    <div>
        <h1>Admin Dashboard</h1>
        <p>Comprehensive overview and management of Nexora systems.</p>
    </div>
</section>

<?php
include "config/db.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['application_id']) && isset($_POST['new_status'])) {
    try {
        $category = isset($_POST['category']) ? $_POST['category'] : 'Scholarship';
        $tableName = ($category === 'Health') ? 'health_requests' : 'scholarship_applications';

        $updateStmt = $pdo->prepare("UPDATE {$tableName} SET status = :status WHERE id = :id");
        $updateStmt->execute([
                ':status' => $_POST['new_status'],
                ':id' => $_POST['application_id']
        ]);
        echo "<section class='content' style='margin-bottom: 0;'><p class='alert-success'>Status updated successfully!</p></section>";
    } catch (PDOException $e) {
        echo "<section class='content' style='margin-bottom: 0;'><p class='alert-error'>Database error updating status.</p></section>";
    }
}

$student_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$admin_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();

$pending_schol = $pdo->query("SELECT COUNT(*) FROM scholarship_applications WHERE status = 'Pending' OR status IS NULL")->fetchColumn(); /*todo not applied == pending??*/
$pending_health = $pdo->query("SELECT COUNT(*) FROM health_requests WHERE status = 'Pending' OR status IS NULL")->fetchColumn();
$total_pending = $pending_schol + $pending_health;

$scholarship_stats = $pdo->query("SELECT scholarship, COUNT(*) as total, SUM(CASE WHEN status='Approved' THEN 1 ELSE 0 END) as approved FROM scholarship_applications GROUP BY scholarship")->fetchAll(PDO::FETCH_ASSOC);
$health_stats = $pdo->query("SELECT service_type, COUNT(*) as total, SUM(CASE WHEN status='Approved' THEN 1 ELSE 0 END) as approved FROM health_requests GROUP BY service_type")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content"
         style="background: transparent; box-shadow: none; padding: 0; backdrop-filter: none; margin-bottom: 10px;">

    <div class="admin-grid grid-3">
        <div class="admin-card">
            <h2>Platform Users</h2>
            <div class="stat-row">No. of registered students: <strong
                        class="stat-highlight"><?php echo $student_count; ?></strong></div>
            <div class="stat-row">No. of registered admins: <strong
                        class="stat-highlight"><?php echo $admin_count; ?></strong></div>
        </div>
        <div class="admin-card">
            <h2>Pending Actions</h2>
            <div class="stat-row">Total Pending Requests: <strong class="stat-highlight"
                                                                  style="color: #856404;"><?php echo $total_pending; ?></strong>
            </div>
            <div class="stat-row" style="color: gray; font-size: 0.9em;">
                (<?php echo $pending_schol; ?> Scholarships, <?php echo $pending_health; ?> Health)
            </div>
        </div>

        <!-- Scholarship Stats -->
        <div class="admin-card">
            <h2>Scholarships (Approved/Total)</h2>
            <div class="stat-row">
                <?php foreach ($scholarship_stats as $stat): ?>
                    &#8226; <?php echo htmlspecialchars($stat['scholarship']); ?>:
                    <strong><?php echo isset($stat['approved']) ? $stat['approved'] : 0; ?>
                        / <?php echo $stat['total']; ?></strong><br>
                <?php endforeach; ?>
                <?php if (empty($scholarship_stats)) echo "No data yet."; ?>
            </div>
        </div>
        <div class="admin-card">
            <h2>Health (Approved/Total)</h2>
            <div class="stat-row">
                <?php foreach ($health_stats as $stat): ?>
                    &#8226; <?php echo htmlspecialchars($stat['service_type']); ?>:
                    <strong><?php echo isset($stat['approved']) ? $stat['approved'] : 0; ?> / <?php echo $stat['total']; ?></strong><br>
                <?php endforeach; ?>
                <?php if (empty($health_stats)) echo "No data yet."; ?>
            </div>
        </div>
        <div class="admin-card">
            <h2>Resources (Approved/Total)</h2>
            <div class="stat-row" style="color: gray;">
                Module coming soon...
            </div>
        </div>
    </div>
</section>
<section class="content">
    <div class="table-container">
        <h2 style="margin-bottom: 15px;">Scholarship Applications</h2>
        <table class="data-table">
            <thead>
            <tr>
                <th>Date</th>
                <th>Applicant</th>
                <th>Scholarship</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php
            try {
                $stmt = $pdo->query("
                        SELECT sa.*, u.full_name, u.email   /*todo see whether shortcuts are suitable*/
                        FROM scholarship_applications sa 
                        JOIN users u ON sa.registration_no = u.registration_no 
                        ORDER BY sa.submitted_at DESC
                    ");
                $applications = $stmt->fetchAll();

                if (count($applications) > 0) {
                    foreach ($applications as $app) {
                        $date = date('M d, Y h:i A', strtotime($app['submitted_at']));
                        $status = isset($app['status']) ? $status = $app['status'] : 'Pending';

                        $statusClass = 'status-pending';
                        if ($status === 'Approved') {
                            $statusClass = 'status-approved';
                        }
                        if ($status === 'Rejected') {
                            $statusClass = 'status-rejected';
                        }

                        echo "<tr>";
                        echo "<td><span class='sub-text'>" . htmlspecialchars($date) . "</span></td>";
                        echo "<td>
                                    <strong>" . htmlspecialchars($app['full_name']) . "</strong><br>
                                    <span class='sub-text'>" . htmlspecialchars($app['email']) . " (" . htmlspecialchars($app['registration_no']) . ")</span>
                                  </td>";
                        echo "<td>" . htmlspecialchars($app['scholarship']) . "</td>";

                        echo "<td><span class='status-badge {$statusClass}'>" . htmlspecialchars($status) . "</span></td>";

                        echo "<td class='text-center'>
                                    <form method='POST' class='action-form'>
                                        <input type='hidden' name='application_id' value='" . htmlspecialchars($app['id']) . "'>
                                        <input type='hidden' name='category' value='Scholarship'>
                                        <select name='new_status' onchange='this.form.submit()' class='action-select'>
                                            <option value='' disabled selected>Change Status...</option>
                                            <option value='Approved'>Approve</option>
                                            <option value='Rejected'>Reject</option>
                                            <option value='Pending'>Set to Pending</option>
                                        </select>
                                    </form>
                                  </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No scholarship requests found.</td></tr>";
                }
            } catch (PDOException $e) {
                echo "<tr><td colspan='5' class='text-center alert-error'>Could not load applications.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Health Section -->
<section class="content">
    <div class="table-container">
        <h2 style="margin-bottom: 15px;">Health Appointments</h2>
        <table class="data-table">
            <thead>
            <tr>
                <th>Date</th>
                <th>Student</th>
                <th>Service</th>
                <th>Requested Time</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php
            try {
                $stmt = $pdo->query("
                        SELECT hr.*, u.full_name, u.email 
                        FROM health_requests hr 
                        JOIN users u ON hr.registration_no = u.registration_no 
                        ORDER BY hr.submitted_at DESC
                    ");
                $health_apps = $stmt->fetchAll();

                if (count($health_apps) > 0) {
                    foreach ($health_apps as $app) {
                        $date = date('M d, Y h:i A', strtotime($app['submitted_at']));
                        $status = isset($app['status']) ? $app['status'] : 'Pending';
                        $pref = htmlspecialchars($app['preferred_date']) . ' (' . htmlspecialchars($app['preferred_time']) . ')';

                        $statusClass = 'status-pending';
                        if ($status === 'Approved') {
                            $statusClass = 'status-approved';
                        }
                        if ($status === 'Rejected') {
                            $statusClass = 'status-rejected';
                        }

                        echo "<tr>";
                        echo "<td><span class='sub-text'>" . htmlspecialchars($date) . "</span></td>";
                        echo "<td>
                                    <strong>" . htmlspecialchars($app['full_name']) . "</strong><br>
                                    <span class='sub-text'>" . htmlspecialchars($app['email']) . " (" . htmlspecialchars($app['registration_no']) . ")</span>
                                  </td>";
                        echo "<td>" . htmlspecialchars($app['service_type']) . "</td>";
                        echo "<td>" . $pref . "</td>";
                        echo "<td><span class='status-badge {$statusClass}'>" . htmlspecialchars($status) . "</span></td>";

                        echo "<td class='text-center'>
                                    <form method='POST' class='action-form'>
                                        <input type='hidden' name='application_id' value='" . htmlspecialchars($app['id']) . "'>
                                        <input type='hidden' name='category' value='Health'>
                                        <select name='new_status' onchange='this.form.submit()' class='action-select'>
                                            <option value='' disabled selected>Change Status...</option>
                                            <option value='Approved'>Approve</option>
                                            <option value='Rejected'>Reject</option>
                                            <option value='Pending'>Set to Pending</option>
                                        </select>
                                    </form>
                                  </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No health requests found.</td></tr>";
                }
            } catch (PDOException $e) {
                echo "<tr><td colspan='6' class='text-center alert-error'>Could not load applications.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</section>