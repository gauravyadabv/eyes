<?php
require_once 'auth.php';
require_once __DIR__ . '/../../config.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM inquiries WHERE id = ?")->execute([$id]);
    header('Location: inquiries.php');
    exit;
}

$inquiries = $pdo->query("SELECT * FROM inquiries ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-header">
            <h2>Contact Inquiries</h2>
        </div>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($inquiries) > 0): ?>
                        <?php foreach($inquiries as $inq): ?>
                        <tr>
                            <td><?php echo date('d M Y, H:i', strtotime($inq['created_at'])); ?></td>
                            <td><?php echo htmlspecialchars($inq['name']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($inq['phone']); ?><br>
                                <small><?php echo htmlspecialchars($inq['email']); ?></small>
                            </td>
                            <td><strong><?php echo htmlspecialchars($inq['subject']); ?></strong></td>
                            <td><?php echo nl2br(htmlspecialchars($inq['message'])); ?></td>
                            <td>
                                <a href="?delete=<?php echo $inq['id']; ?>" class="admin-btn btn-delete" onclick="return confirm('Are you sure?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No inquiries found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
