<?php
$admin_display_name = $_SESSION['admin_username'] ?? 'Admin';

require_once __DIR__ . '/db.php';
$topbar_new_enquiries = 0;
try {
    $conn_topbar = get_db_connection();
    $tb_res = $conn_topbar->query("SELECT COUNT(*) as unread FROM enquiries WHERE status = 'New'");
    if ($tb_res && $tb_row = $tb_res->fetch_assoc()) {
        $topbar_new_enquiries = intval($tb_row['unread']);
    }
} catch (Exception $e) {
    $topbar_new_enquiries = 0;
}
?>
<!-- Topbar Navigation -->
<header class="glr-topbar">
    
    <!-- Topbar Left: Toggler & Search -->
    <div class="glr-topbar-left">
        <button type="button" class="sidebar-toggle-btn d-lg-none" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>

        <div class="glr-topbar-search d-none d-md-block">
            <!-- <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search catalog or enquiries..."> -->
        </div>
    </div>

    <!-- Topbar Right: Profile & Notifications -->
    <div class="glr-topbar-right d-flex align-items-center gap-3">
        
        <!-- Notification Bell Icon with Red Dot -->
        <a href="enquiries" class="position-relative text-dark text-decoration-none p-2 rounded-circle hover-bg-light" title="<?php echo $topbar_new_enquiries > 0 ? $topbar_new_enquiries . ' New Enquiries' : 'No New Enquiries'; ?>" style="font-size: 18px; color: #334155;">
            <i class="fa-regular fa-bell"></i>
            <?php if ($topbar_new_enquiries > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" style="width: 10px; height: 10px; animation: pulseRedDot 2s infinite;">
                    <span class="visually-hidden">New enquiries alert</span>
                </span>
            <?php endif; ?>
        </a>
        
        <a href="settings" class="admin-profile-btn text-decoration-none" title="Account Settings">
            <div class="admin-avatar-circle">
                <?php echo strtoupper(substr($admin_display_name, 0, 1)); ?>
            </div>
            <div class="d-none d-sm-block">
                <div style="font-weight: 700; font-size: 18px; line-height: 1.2; color: #0B2A59;"><?php echo htmlspecialchars(ucfirst($admin_display_name)); ?></div>
                <div style="font-size: 17px; color: #64748b; font-weight: 500;">Administrator</div>
            </div>
        </a>

    </div>

</header>
