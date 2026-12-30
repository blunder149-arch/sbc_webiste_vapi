<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');

require_once __DIR__ . '/db.php';
$new_enquiries_badge_count = 0;
try {
    $conn_sidebar = get_db_connection();
    $badge_res = $conn_sidebar->query("SELECT COUNT(*) as unread FROM enquiries WHERE status = 'New'");
    if ($badge_res && $b_row = $badge_res->fetch_assoc()) {
        $new_enquiries_badge_count = intval($b_row['unread']);
    }
} catch (Exception $e) {
    $new_enquiries_badge_count = 0;
}
?>
<style>
@keyframes pulseRedDot {
    0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
    70% { transform: scale(1.06); box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
    100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
}
.glr-sidebar .badge-new-dot {
    animation: pulseRedDot 2s infinite;
    background-color: #ef4444 !important;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 12px;
}
</style>

<!-- Sidebar Navigation -->
<aside class="glr-sidebar" id="glrSidebar">
    
    <!-- Brand Logo Area -->
    <div class="glr-sidebar-brand">
        <a href="dashboard" style="display:block; width:100%; max-width:200px;">
            <img src="../images/logo.svg" alt="Shree Balaji Corporation" style="background:#fff; padding:6px 10px; border-radius:8px; width:100%; height:auto; max-height:48px; object-fit:contain; display:block;">
        </a>
        <button type="button" class="sidebar-toggle-btn d-lg-none text-white" onclick="toggleSidebar()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Navigation Menu Items -->
    <div class="glr-sidebar-menu">
        
        <div class="glr-menu-label">Main Menu</div>
        <ul style="padding: 0; margin: 0;">
            
            <!-- Dashboard Link -->
            <li class="glr-nav-item">
                <a href="dashboard" class="glr-nav-link <?php echo ($current_page === 'dashboard') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Categories Link -->
            <li class="glr-nav-item">
                <a href="categories" class="glr-nav-link <?php echo ($current_page === 'categories') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-folder"></i>
                    <span>Categories</span>
                </a>
            </li>

            <!-- Products Link -->
            <li class="glr-nav-item">
                <a href="products" class="glr-nav-link <?php echo ($current_page === 'products' || $current_page === 'add-product' || $current_page === 'edit-product') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-cube"></i>
                    <span>Products</span>
                </a>
            </li>

            <!-- Enquiries Link -->
            <li class="glr-nav-item">
                <a href="enquiries" class="glr-nav-link <?php echo ($current_page === 'enquiries') ? 'active' : ''; ?> d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-envelope"></i>
                        <span>Enquiries</span>
                    </div>
                    <?php if ($new_enquiries_badge_count > 0): ?>
                        <span class="badge badge-new-dot" title="<?php echo $new_enquiries_badge_count; ?> New Enquiries">
                            <?php echo $new_enquiries_badge_count; ?> New
                        </span>
                    <?php endif; ?>
                </a>
            </li>

        </ul>

        <div class="glr-menu-label" style="margin-top: 15px;">System</div>
        <ul style="padding: 0; margin: 0;">
            
            <!-- Settings Link -->
            <li class="glr-nav-item">
                <a href="settings" class="glr-nav-link <?php echo ($current_page === 'settings') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

            <!-- Logout Link -->
            <li class="glr-nav-item">
                <a href="logout" class="glr-nav-link" style="color: #fca5a5;">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </li>

        </ul>

    </div>

</aside>
