<?php
require_once 'auth.php';
// Pass false so background polling verifies session without resetting the inactivity clock
check_admin_auth(false);
require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/json');

$conn = get_db_connection();

// 1. Calculate Real-Time Stats directly from MySQL
$cat_res = $conn->query("SELECT COUNT(*) as total FROM categories");
$total_categories = $cat_res ? intval($cat_res->fetch_assoc()['total']) : 0;

$prod_res = $conn->query("SELECT COUNT(*) as total FROM product");
$total_products = $prod_res ? intval($prod_res->fetch_assoc()['total']) : 0;

$enq_res = $conn->query("SELECT COUNT(*) as total FROM enquiries");
$total_enquiries = $enq_res ? intval($enq_res->fetch_assoc()['total']) : 0;

$new_enq_res = $conn->query("SELECT COUNT(*) as total FROM enquiries WHERE status = 'New'");
$new_enquiries_count = $new_enq_res ? intval($new_enq_res->fetch_assoc()['total']) : 0;

// 2. Latest 5 Enquiries from MySQL
$recent_enquiries_res = $conn->query("SELECT * FROM enquiries ORDER BY id DESC LIMIT 5");
$formatted_recent = [];

if ($recent_enquiries_res) {
    while ($enq = $recent_enquiries_res->fetch_assoc()) {
        $status = $enq['status'] ?? 'New';
        $badge_class = 'bg-success';
        if ($status === 'In Contact') $badge_class = 'bg-warning text-dark';
        if ($status === 'Resolved') $badge_class = 'bg-secondary';

        $formatted_recent[] = [
            'id' => 'ENQ-' . sprintf("%04d", $enq['id']),
            'name' => $enq['name'] ?? 'Unknown Customer',
            'company' => $enq['company'] ?? 'N/A',
            'product' => $enq['product'] ?? 'General Enquiry',
            'date' => date('Y-m-d H:i', strtotime($enq['created_at'])),
            'status' => $status,
            'badge_class' => $badge_class
        ];
    }
}

// 3. Category Distribution Overview from MySQL
$category_overview = [];
$cat_names = [];
$cat_counts = [];

$colors = ['#0f6b3a', '#0284c7', '#d97706', '#7c3aed', '#ec4899', '#10b981', '#6366f1', '#f59e0b', '#8b5cf6', '#ef4444'];
$icons = ['fa-faucet', 'fa-glasses', 'fa-diagram-project', 'fa-circle-dot', 'fa-cubes', 'fa-boxes-stacked', 'fa-layer-group', 'fa-wrench', 'fa-screwdriver-wrench', 'fa-vial'];
$bgs = ['#e6f4ed', '#e0f2fe', '#fef3c7', '#f3e8ff', '#fce7f3', '#d1fae5', '#e0e7ff', '#fef3c7', '#ede9fe', '#fee2e2'];

$all_cats_res = $conn->query("SELECT c.id, c.categories as name, COUNT(p.id) as prod_count FROM categories c LEFT JOIN product p ON c.id = p.categories_id GROUP BY c.id ORDER BY c.id ASC");

if ($all_cats_res) {
    $index = 0;
    while ($cat = $all_cats_res->fetch_assoc()) {
        $prod_count = intval($cat['prod_count']);
        $category_overview[] = [
            'id' => $cat['id'],
            'name' => $cat['name'],
            'count' => $prod_count,
            'icon' => $icons[$index % count($icons)],
            'badge_bg' => $bgs[$index % count($bgs)],
            'color' => $colors[$index % count($colors)]
        ];

        if ($prod_count > 0) {
            $cat_names[] = $cat['name'];
            $cat_counts[] = $prod_count;
        }
        $index++;
    }
}

echo json_encode([
    'status' => 'success',
    'timestamp' => date('H:i:s'),
    'stats' => [
        'total_categories' => $total_categories,
        'total_products' => $total_products,
        'total_enquiries' => $total_enquiries,
        'new_enquiries' => $new_enquiries_count
    ],
    'recent_enquiries' => $formatted_recent,
    'category_overview' => $category_overview,
    'chart_donut' => [
        'series' => $cat_counts,
        'labels' => $cat_names
    ]
], JSON_PRETTY_PRINT);
?>
