<?php
require_once 'auth.php';
require_once __DIR__ . '/../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update settings
    $fields = ['stats_patients', 'stats_success', 'stats_awards', 'stats_doctors', 'contact_phone', 'contact_email', 'branch_asarwa', 'branch_odhav', 'branch_naroda'];
    
    $stmt = $pdo->prepare("UPDATE settings SET setting_value = :value WHERE setting_key = :key");
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            $stmt->execute(['value' => $_POST[$field], 'key' => $field]);
        }
    }
    $success = "Settings updated successfully!";
}

// Fetch current settings
$settingsData = $pdo->query("SELECT * FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-header">
            <h2>Site Settings</h2>
        </div>

        <?php if (isset($success)): ?>
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <div class="admin-table-container">
            <form method="POST">
                <h3 style="margin-bottom: 20px; color: var(--primary-dark);">Statistics</h3>
                <div class="form-row-2">
                    <div class="form-group">
                        <label>Happy Patients</label>
                        <input type="text" name="stats_patients" class="form-control" value="<?php echo htmlspecialchars($settingsData['stats_patients'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Success Rate</label>
                        <input type="text" name="stats_success" class="form-control" value="<?php echo htmlspecialchars($settingsData['stats_success'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Awards</label>
                        <input type="text" name="stats_awards" class="form-control" value="<?php echo htmlspecialchars($settingsData['stats_awards'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Expert Doctors</label>
                        <input type="text" name="stats_doctors" class="form-control" value="<?php echo htmlspecialchars($settingsData['stats_doctors'] ?? ''); ?>">
                    </div>
                </div>

                <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border);">

                <h3 style="margin-bottom: 20px; color: var(--primary-dark);">Contact & Locations</h3>
                <div class="form-row-2">
                    <div class="form-group">
                        <label>Global Phone</label>
                        <input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($settingsData['contact_phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Global Email</label>
                        <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settingsData['contact_email'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Branch: Asarwa</label>
                    <textarea name="branch_asarwa" class="form-control" style="min-height: 60px;"><?php echo htmlspecialchars($settingsData['branch_asarwa'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Branch: Odhav</label>
                    <textarea name="branch_odhav" class="form-control" style="min-height: 60px;"><?php echo htmlspecialchars($settingsData['branch_odhav'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Branch: Naroda</label>
                    <textarea name="branch_naroda" class="form-control" style="min-height: 60px;"><?php echo htmlspecialchars($settingsData['branch_naroda'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="submit-btn-premium">Save Settings</button>
            </form>
        </div>
    </div>
</body>
</html>
