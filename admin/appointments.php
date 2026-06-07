<?php
require_once 'auth.php';
require_once __DIR__ . '/../../config.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM appointments WHERE id = ?")->execute([$id]);
    header('Location: appointments.php');
    exit;
}

$appointments = $pdo->query("SELECT * FROM appointments ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-header">
            <h2>Appointments</h2>
        </div>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date & Time</th>
                        <th>Patient Name</th>
                        <th>Contact</th>
                        <th>Service/Doctor</th>
                        <th>Message</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($appointments) > 0): ?>
                        <?php foreach($appointments as $appt): ?>
                        <tr>
                            <td><?php echo $appt['id']; ?></td>
                            <td><?php echo htmlspecialchars($appt['date'] . ' ' . $appt['time']); ?></td>
                            <td><?php echo htmlspecialchars($appt['name']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($appt['phone']); ?><br>
                                <small><?php echo htmlspecialchars($appt['email']); ?></small>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($appt['service']); ?></strong><br>
                                <?php echo htmlspecialchars($appt['doctor']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($appt['message']); ?></td>
                            <td>
                                <a href="?delete=<?php echo $appt['id']; ?>" class="admin-btn btn-delete" onclick="return confirm('Are you sure?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No appointments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
