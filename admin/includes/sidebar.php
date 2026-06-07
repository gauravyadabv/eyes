<?php
$currentPage = basename($_SERVER['PHP_SELF']);
function isActiveAdmin($pageName, $currentPage) {
    return ($pageName === $currentPage) ? 'active' : '';
}
?>
<div class="admin-sidebar">
    <div class="admin-sidebar-logo">
        Admin Panel
    </div>
    <div class="admin-nav">
        <a href="index.php" class="<?php echo isActiveAdmin('index.php', $currentPage); ?>"><i class="fas fa-home"></i> Dashboard</a>
        <a href="settings.php" class="<?php echo isActiveAdmin('settings.php', $currentPage); ?>"><i class="fas fa-cog"></i> Settings</a>
        <a href="blogs.php" class="<?php echo isActiveAdmin('blogs.php', $currentPage); ?>"><i class="fas fa-blog"></i> Blogs</a>
        <a href="jobs.php" class="<?php echo isActiveAdmin('jobs.php', $currentPage); ?>"><i class="fas fa-briefcase"></i> Careers / Jobs</a>
        <a href="appointments.php" class="<?php echo isActiveAdmin('appointments.php', $currentPage); ?>"><i class="far fa-calendar-check"></i> Appointments</a>
        <a href="inquiries.php" class="<?php echo isActiveAdmin('inquiries.php', $currentPage); ?>"><i class="fas fa-envelope"></i> Inquiries</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <a href="../index.php" target="_blank" style="margin-top:20px; border-top:1px solid rgba(255,255,255,0.1);"><i class="fas fa-external-link-alt"></i> View Site</a>
    </div>
</div>
