<?php
require_once('connection.inc.php');
require_once('functions.inc.php');

header('Content-Type: application/xml; charset=utf-8');

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'www.shreebalajicorps.com';
$is_local = (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false);
$base_url = $is_local ? SITE_PATH : 'https://www.shreebalajicorps.com/';

$today = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$static_pages = [
    ['loc' => $base_url, 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => $base_url . 'about-us', 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => $base_url . 'all-products', 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => $base_url . 'our-services', 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => $base_url . 'contact-us', 'priority' => '0.8', 'changefreq' => 'monthly'],
];

foreach ($static_pages as $p) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($p['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>{$today}</lastmod>\n";
    echo "    <changefreq>{$p['changefreq']}</changefreq>\n";
    echo "    <priority>{$p['priority']}</priority>\n";
    echo "  </url>\n";
}


$cat_res = mysqli_query($con, "SELECT categories FROM categories WHERE status=1 ORDER BY id ASC");
if ($cat_res) {
    while ($row = mysqli_fetch_assoc($cat_res)) {
        $slug = make_slug($row['categories']);
        if ($slug !== '') {
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($base_url . 'products/' . $slug, ENT_XML1, 'UTF-8') . "</loc>\n";
            echo "    <lastmod>{$today}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.9</priority>\n";
            echo "  </url>\n";
        }
    }
}

echo '</urlset>';
