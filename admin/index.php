<?php
require_once 'auth.php';
require_once __DIR__ . '/../../config.php';

// Get counts for dashboard
$blogsCount = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
$jobsCount = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$appointmentsCount = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$inquiriesCount = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();

// Get recent appointments
$recentAppointments = $pdo->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-header">
            <h2>Dashboard Overview</h2>
            <div>Welcome, Admin</div>
        </div>

        <div class="admin-stats-grid">
            <div class="admin-stat-card">
                <i class="fas fa-blog"></i>
                <div>
                    <h3><?php echo $blogsCount; ?></h3>
                    <p>Total Blogs</p>
                </div>
            </div>
            <div class="admin-stat-card">
                <i class="fas fa-briefcase"></i>
                <div>
                    <h3><?php echo $jobsCount; ?></h3>
                    <p>Open Jobs</p>
                </div>
            </div>
            <div class="admin-stat-card">
                <i class="far fa-calendar-check"></i>
                <div>
                    <h3><?php echo $appointmentsCount; ?></h3>
                    <p>Appointments</p>
                </div>
            </div>
            <div class="admin-stat-card">
                <i class="fas fa-envelope"></i>
                <div>
                    <h3><?php echo $inquiriesCount; ?></h3>
                    <p>New Inquiries</p>
                </div>
            </div>
        </div>

        <div class="admin-table-container">
            <h3 style="margin-bottom: 20px; color: var(--primary-dark);">Recent Appointments</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Patient Name</th>
                        <th>Phone</th>
                        <th>Service/Doctor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recentAppointments) > 0): ?>
                        <?php foreach($recentAppointments as $appt): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($appt['date'] . ' ' . $appt['time']); ?></td>
                            <td><?php echo htmlspecialchars($appt['name']); ?></td>
                            <td><?php echo htmlspecialchars($appt['phone']); ?></td>
                            <td><?php echo htmlspecialchars($appt['service'] . ' / ' . $appt['doctor']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No recent appointments</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
