<?php
require_once 'auth.php';

// Enforce Z+ Admin Authentication Security Check
check_admin_auth();

$page_title = "Admin Dashboard | Shree Balaji Corporation";
$conn = get_db_connection();

// Load Initial Categories, Products, and Enquiries Data directly from sbc_db
$all_categories = [];
$c_res = $conn->query("SELECT c.id, c.categories as name, COUNT(p.id) as prod_count FROM categories c LEFT JOIN product p ON c.id = p.categories_id GROUP BY c.id ORDER BY c.id ASC");
if ($c_res) {
    while ($r = $c_res->fetch_assoc()) {
        $all_categories[] = $r;
    }
}

$total_categories = count($all_categories);
$p_res = $conn->query("SELECT COUNT(*) as total FROM product");
$total_products = $p_res ? intval($p_res->fetch_assoc()['total']) : 0;

$e_res = $conn->query("SELECT COUNT(*) as total FROM enquiries");
$total_enquiries = $e_res ? intval($e_res->fetch_assoc()['total']) : 0;

$ne_res = $conn->query("SELECT COUNT(*) as total FROM enquiries WHERE status = 'New'");
$new_enquiries_count = $ne_res ? intval($ne_res->fetch_assoc()['total']) : 0;

// Latest 5 Enquiries
$recent_enquiries = [];
$re_res = $conn->query("SELECT * FROM enquiries ORDER BY id DESC LIMIT 5");
if ($re_res) {
    while ($enq = $re_res->fetch_assoc()) {
        $recent_enquiries[] = [
            'id' => 'ENQ-' . sprintf("%04d", $enq['id']),
            'name' => $enq['name'] ?? 'Unknown',
            'company' => $enq['company'] ?? 'N/A',
            'product' => $enq['product'] ?? 'General Enquiry',
            'date' => date('Y-m-d H:i', strtotime($enq['created_at'])),
            'status' => $enq['status'] ?? 'New'
        ];
    }
}

// Build dynamic category overview
$category_overview = [];
$colors = ['#0f6b3a', '#0284c7', '#d97706', '#7c3aed', '#ec4899', '#10b981', '#6366f1', '#f59e0b'];
$icons = ['fa-gears', 'fa-spool', 'fa-industry', 'fa-wrench', 'fa-cubes', 'fa-boxes-stacked', 'fa-layer-group', 'fa-screwdriver-wrench'];
$bgs = ['#e6f4ed', '#e0f2fe', '#fef3c7', '#f3e8ff', '#fce7f3', '#d1fae5', '#e0e7ff', '#fef3c7'];

foreach ($all_categories as $index => $cat) {
    $category_overview[] = [
        'name' => $cat['name'],
        'count' => intval($cat['prod_count']),
        'icon' => $icons[$index % count($icons)],
        'badge_bg' => $bgs[$index % count($bgs)],
        'color' => $colors[$index % count($colors)]
    ];
}

// Include Modular Header, Sidebar, Topbar
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';
?>

<style>
    /* Modern Dashboard Animations & Real-time Styles */
    @keyframes livePulseDot {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(15, 107, 58, 0.7); }
        70% { transform: scale(1.2); box-shadow: 0 0 0 8px rgba(15, 107, 58, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(15, 107, 58, 0); }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .live-pulse-dot {
        width: 10px;
        height: 10px;
        background-color: #0f6b3a;
        border-radius: 50%;
        display: inline-block;
        animation: livePulseDot 2s infinite;
    }

    .stat-card-animated {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border-radius: 16px;
    }

    .stat-card-animated:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(15, 107, 58, 0.12) !important;
    }

    .stat-number-anim {
        font-feature-settings: "tnum";
        font-variant-numeric: tabular-nums;
        transition: color 0.3s ease;
    }

    .live-status-pill {
        background: #e6f4ed;
        color: #0f6b3a;
        border: 1px solid #a7f3d0;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
</style>

<!-- Main Content Area -->
<main class="glr-main-content">
    
    <!-- 1. Welcome Banner with Real-time Live Badge -->
    <div class="welcome-banner-card animate-fade-in-up d-flex align-items-center justify-content-between flex-wrap gap-3" style="border-radius: 18px; padding: 24px 28px;">
        <div>
            <h1 class="welcome-banner-title mb-1">Welcome back, Admin !!</h1>
            <p class="welcome-banner-subtitle mb-0">
                Here's what's happening with your product catalog and customer enquiries today.
            </p>
        </div>
        <div>
            <div class="live-status-pill shadow-sm">
                <span class="live-pulse-dot"></span>
                <span>REALTIME LIVE MONITORING</span>
                <span id="live_last_sync" class="text-muted ms-1" style="font-size: 11px; font-weight: 500;">(Syncing...)</span>
            </div>
        </div>
    </div>

    <!-- 2. Top 4 Stat Cards Row -->
    <div class="row g-4 mb-4">
        
        <!-- Total Categories Card -->
        <div class="col-lg-3 col-sm-6 col-12 animate-fade-in-up" style="animation-delay: 0.1s;">
            <a href="categories" class="text-decoration-none d-block">
                <div class="glr-card stat-card-animated" id="card_categories" style="cursor: pointer;">
                    <div class="stat-icon-box blue">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <div class="stat-number stat-number-anim" id="stat_categories" data-value="<?php echo $total_categories; ?>">0</div>
                    <div class="stat-text-label">Total Categories</div>
                </div>
            </a>
        </div>

        <!-- Total Products Card -->
        <div class="col-lg-3 col-sm-6 col-12 animate-fade-in-up" style="animation-delay: 0.2s;">
            <a href="products" class="text-decoration-none d-block">
                <div class="glr-card stat-card-animated" id="card_products" style="cursor: pointer;">
                    <div class="stat-icon-box green">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div class="stat-number stat-number-anim" id="stat_products" data-value="<?php echo $total_products; ?>">0</div>
                    <div class="stat-text-label">Total Products</div>
                </div>
            </a>
        </div>

        <!-- Total Enquiries Card -->
        <div class="col-lg-3 col-sm-6 col-12 animate-fade-in-up" style="animation-delay: 0.3s;">
            <a href="enquiries" class="text-decoration-none d-block">
                <div class="glr-card stat-card-animated" id="card_enquiries" style="cursor: pointer;">
                    <div class="stat-icon-box amber">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                    <div class="stat-number stat-number-anim" id="stat_enquiries" data-value="<?php echo $total_enquiries; ?>">0</div>
                    <div class="stat-text-label">Total Enquiries</div>
                </div>
            </a>
        </div>

        <!-- New Enquiries Card -->
        <div class="col-lg-3 col-sm-6 col-12 animate-fade-in-up" style="animation-delay: 0.4s;">
            <a href="enquiries" class="text-decoration-none d-block">
                <div class="glr-card stat-card-animated" id="card_new_enquiries" style="cursor: pointer;">
                    <div class="stat-icon-box purple">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div class="stat-number stat-number-anim" id="stat_new_enquiries" data-value="<?php echo $new_enquiries_count; ?>">0</div>
                    <div class="stat-text-label">New Enquiries</div>
                </div>
            </a>
        </div>

    </div>

    <!-- 3. Main Content Row: Real-time Tables & Category Overview -->
    <div class="row g-4">
        
        <!-- Recent Enquiries List Card -->
        <div class="col-lg-8 col-12 animate-fade-in-up" style="animation-delay: 0.5s;">
            <div class="glr-card" style="border-radius: 16px;">
                <div class="glr-card-header">
                    <h3 class="glr-card-title fw-bold" style="color: var(--glr-dark);"><i class="fa-solid fa-clock-rotate-left me-2 text-danger"></i> Recent Enquiries</h3>
                    <a href="enquiries" class="btn btn-sm btn-outline-danger fw-bold px-3" style="border-radius: 8px;">View All Enquiries</a>
                </div>

                <div class="table-responsive">
                    <table class="glr-table">
                        <thead>
                            <tr>
                                <th style="font-size: 16px;">Customer / Company</th>
                                <th style="font-size: 16px;">Product Interest</th>
                                <th style="font-size: 16px;">Date</th>
                                <th class="text-center" style="font-size: 16px;">Status</th>
                            </tr>
                        </thead>
                        <tbody id="recentEnquiriesTbody">
                            <?php if (empty($recent_enquiries)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted" style="font-size: 16px;">No customer enquiries found yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_enquiries as $enquiry): ?>
                                    <?php 
                                        $status = $enquiry['status'] ?? 'New';
                                        $badge_class = 'bg-success';
                                        if ($status === 'In Contact') $badge_class = 'bg-warning text-dark';
                                        if ($status === 'Resolved') $badge_class = 'bg-secondary';
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold" style="color: #0f172a; font-size: 16px;"><?php echo htmlspecialchars($enquiry['name'] ?? ''); ?></div>
                                            <div style="font-size: 14px; color: #64748b;"><?php echo htmlspecialchars($enquiry['company'] ?? 'N/A'); ?></div>
                                        </td>
                                        <td class="fw-semibold" style="color: var(--glr-navy-dark); font-size: 16px;">
                                            <?php echo htmlspecialchars($enquiry['product'] ?? 'General Enquiry'); ?>
                                        </td>
                                        <td style="color: #64748b; font-size: 14px;">
                                            <?php echo htmlspecialchars($enquiry['date'] ?? ''); ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge <?php echo $badge_class; ?> px-3 py-2 fw-bold" style="border-radius: 20px; font-size: 16px;">
                                                <?php echo htmlspecialchars($status); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Category Overview List Card -->
        <div class="col-lg-4 col-12 animate-fade-in-up" style="animation-delay: 0.6s;">
            <div class="glr-card" style="border-radius: 16px;">
                <div class="glr-card-header">
                    <h3 class="glr-card-title fw-bold" style="color: var(--glr-dark);"><i class="fa-solid fa-list-ul me-2 text-danger"></i> Category Overview</h3>
                    <a href="categories" class="btn btn-sm btn-light fw-bold px-3 border" style="border-radius: 8px;">Manage</a>
                </div>

                <div class="d-flex flex-column gap-3 mt-2" id="categoryOverviewList">
                    <?php foreach ($category_overview as $cat): ?>
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #f1f5f9; transition: transform 0.2s ease;">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 40px; height: 40px; border-radius: 10px; background-color: <?php echo $cat['badge_bg']; ?>; color: <?php echo $cat['color']; ?>; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                    <i class="fa-solid <?php echo $cat['icon']; ?>"></i>
                                </div>
                                <div>
                                    <div class="fw-bold" style="font-size: 16px; color: #0f172a;"><?php echo htmlspecialchars($cat['name']); ?></div>
                                    <div style="font-size: 13.5px; color: #64748b; font-weight: 500;"><?php echo $cat['count']; ?> Products Active</div>
                                </div>
                            </div>
                            <span class="badge bg-white text-dark border px-3 py-2 fw-bold" style="border-radius: 20px; font-size: 16px;">
                                <?php echo $cat['count']; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>

    </div>

</main>

<!-- Real-time Polling JavaScript Engine -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        
        // 1. Helper Function: Smooth Animated Number Counter
        function animateCounter(element, targetValue, duration = 1200) {
            if (!element) return;
            const startValue = parseInt(element.innerText.replace(/,/g, ''), 10) || 0;
            if (startValue === targetValue) return;

            const startTime = performance.now();
            function updateNumber(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                // Ease out quad
                const easeProgress = 1 - (1 - progress) * (1 - progress);
                const currentValue = Math.floor(startValue + (targetValue - startValue) * easeProgress);

                element.innerText = currentValue.toLocaleString();

                if (progress < 1) {
                    requestAnimationFrame(updateNumber);
                } else {
                    element.innerText = targetValue.toLocaleString();
                }
            }
            requestAnimationFrame(updateNumber);
        }

        // Animate initial counters on page load
        const statElems = {
            categories: document.getElementById('stat_categories'),
            products: document.getElementById('stat_products'),
            enquiries: document.getElementById('stat_enquiries'),
            new_enquiries: document.getElementById('stat_new_enquiries')
        };

        Object.keys(statElems).forEach(key => {
            if (statElems[key]) {
                const target = parseInt(statElems[key].dataset.value, 10) || 0;
                animateCounter(statElems[key], target, 1400);
            }
        });

        // 2. Real-Time Background Polling Engine (Every 4 seconds)
        function fetchRealtimeDashboardData() {
            fetch('api-dashboard.php')
                .then(response => {
                    if (response.status === 401) {
                        window.location.href = 'login?sec_err=timeout';
                        return null;
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data) return;
                    if (data.status === 'expired') {
                        window.location.href = 'login?sec_err=timeout';
                        return;
                    }
                    if (data.status === 'success') {
                        // Update Sync Timestamp
                        const syncElem = document.getElementById('live_last_sync');
                        if (syncElem) syncElem.innerText = '(Sync: ' + data.timestamp + ')';

                        // Check & Animate Stats
                        const stats = data.stats;
                        if (stats) {
                            if (statElems.categories) animateCounter(statElems.categories, stats.total_categories);
                            if (statElems.products) animateCounter(statElems.products, stats.total_products);
                            if (statElems.enquiries) animateCounter(statElems.enquiries, stats.total_enquiries);
                            if (statElems.new_enquiries) animateCounter(statElems.new_enquiries, stats.new_enquiries);
                        }

                        // Update Recent Enquiries Table
                        const tbody = document.getElementById('recentEnquiriesTbody');
                        if (tbody && data.recent_enquiries) {
                            if (data.recent_enquiries.length === 0) {
                                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">No customer enquiries found yet.</td></tr>';
                            } else {
                                let html = '';
                                data.recent_enquiries.forEach(enq => {
                                    html += `
                                        <tr>
                                            <td>
                                                <div class="fw-bold" style="color: #0f172a; font-size: 14px;">${escapeHTML(enq.name)}</div>
                                                <div style="font-size: 12.5px; color: #64748b;">${escapeHTML(enq.company)}</div>
                                            </td>
                                            <td class="fw-semibold" style="color: var(--glr-theme); font-size: 13.5px;">
                                                ${escapeHTML(enq.product)}
                                            </td>
                                            <td style="color: #64748b; font-size: 13px;">
                                                ${escapeHTML(enq.date)}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge ${enq.badge_class} px-3 py-2 fw-bold" style="border-radius: 20px; font-size: 11.5px;">
                                                    ${escapeHTML(enq.status)}
                                                </span>
                                            </td>
                                        </tr>
                                    `;
                                });
                                tbody.innerHTML = html;
                            }
                        }

                        // Update Category Overview List
                        const catOverviewElem = document.getElementById('categoryOverviewList');
                        if (catOverviewElem && data.category_overview) {
                            let catHtml = '';
                            data.category_overview.forEach(cat => {
                                catHtml += `
                                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #f1f5f9; transition: transform 0.2s ease;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div style="width: 40px; height: 40px; border-radius: 10px; background-color: ${cat.badge_bg}; color: ${cat.color}; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                                <i class="fa-solid ${cat.icon}"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold" style="font-size: 14px; color: #0f172a;">${escapeHTML(cat.name)}</div>
                                                <div style="font-size: 12px; color: #64748b; font-weight: 500;">${cat.count} Products Active</div>
                                            </div>
                                        </div>
                                        <span class="badge bg-white text-dark border px-3 py-2 fw-bold" style="border-radius: 20px; font-size: 12px;">
                                            ${cat.count}
                                        </span>
                                    </div>
                                `;
                            });
                            catOverviewElem.innerHTML = catHtml;
                        }
                    }
                })
                .catch(err => console.error("Realtime Polling Error:", err));
        }

        function escapeHTML(str) {
            if (!str) return '';
            return String(str).replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        // Start Realtime Polling loop every 4 seconds
        setInterval(fetchRealtimeDashboardData, 4000);
        // Initial fetch call after 2 seconds
        setTimeout(fetchRealtimeDashboardData, 2000);

    });
</script>


<?php
// Include Modular Footer
require_once 'includes/footer.php';
?>
