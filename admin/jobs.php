<?php
require_once 'auth.php';
require_once __DIR__ . '/../../config.php';

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $title = $_POST['title'];
    $type = $_POST['type'];
    $location = $_POST['location'];
    $department = $_POST['department'];
    $description = $_POST['description'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE jobs SET title=?, type=?, location=?, department=?, description=? WHERE id=?");
        $stmt->execute([$title, $type, $location, $department, $description, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO jobs (title, type, location, department, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $type, $location, $department, $description]);
    }
    header('Location: jobs.php');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM jobs WHERE id = ?")->execute([(int)$_GET['delete']]);
    header('Location: jobs.php');
    exit;
}

// Handle Edit Fetch
$editJob = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editJob = $stmt->fetch(PDO::FETCH_ASSOC);
}

$jobs = $pdo->query("SELECT * FROM jobs ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-header">
            <h2>Manage Careers & Jobs</h2>
        </div>

        <div class="admin-table-container" style="margin-bottom: 30px;">
            <form method="POST">
                <h3 style="margin-bottom: 20px; color: var(--primary-dark);"><?php echo $editJob ? 'Edit Job' : 'Add New Job'; ?></h3>
                <input type="hidden" name="id" value="<?php echo $editJob['id'] ?? ''; ?>">
                
                <div class="form-row-2">
                    <div class="form-group">
                        <label>Job Title</label>
                        <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($editJob['title'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Job Type (e.g. Full-time, Part-time)</label>
                        <input type="text" name="type" class="form-control" required value="<?php echo htmlspecialchars($editJob['type'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" class="form-control" required value="<?php echo htmlspecialchars($editJob['location'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Department</label>
                        <input type="text" name="department" class="form-control" required value="<?php echo htmlspecialchars($editJob['department'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required><?php echo htmlspecialchars($editJob['description'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="submit-btn-premium"><?php echo $editJob ? 'Update Job' : 'Save Job'; ?></button>
                <?php if($editJob): ?>
                    <a href="jobs.php" class="admin-btn" style="background:#6c757d; padding:14px 28px; margin-left:10px;">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Department</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($jobs as $job): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($job['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($job['type']); ?></td>
                        <td><?php echo htmlspecialchars($job['department']); ?></td>
                        <td><?php echo htmlspecialchars($job['location']); ?></td>
                        <td>
                            <a href="?edit=<?php echo $job['id']; ?>" class="admin-btn btn-edit"><i class="fas fa-edit"></i></a>
                            <a href="?delete=<?php echo $job['id']; ?>" class="admin-btn btn-delete" onclick="return confirm('Are you sure?');"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
