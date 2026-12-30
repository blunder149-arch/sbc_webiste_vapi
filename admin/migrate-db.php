<?php
/**
 * Auto JSON-to-MySQL Data Migration Script
 * Populates glr_website_db database tables from admin/data/*.json
 */
require_once __DIR__ . '/../includes/db.php';

$conn = get_db_connection();
$migrated_count = [
    'categories' => 0,
    'products' => 0,
    'enquiries' => 0,
    'admin_users' => 0
];

// 1. Migrate Categories
$cat_file = __DIR__ . '/data/categories.json';
if (file_exists($cat_file)) {
    $cats = json_decode(file_get_contents($cat_file), true);
    if (is_array($cats)) {
        foreach ($cats as $cat) {
            $id = intval($cat['id'] ?? 0);
            $name = $conn->real_escape_string($cat['name'] ?? '');
            $slug = $conn->real_escape_string($cat['slug'] ?? '');
            $status = $conn->real_escape_string($cat['status'] ?? 'Active');

            if ($id > 0 && !empty($name)) {
                $check = $conn->query("SELECT id FROM categories WHERE id = $id");
                if ($check && $check->num_rows == 0) {
                    $sql = "INSERT INTO categories (id, name, slug, status) VALUES ($id, '$name', '$slug', '$status')";
                    if ($conn->query($sql))
                        $migrated_count['categories']++;
                }
            }
        }
    }
}

// 2. Migrate Products
$prod_file = __DIR__ . '/data/products.json';
if (file_exists($prod_file)) {
    $prods = json_decode(file_get_contents($prod_file), true);
    if (is_array($prods)) {
        foreach ($prods as $p) {
            $id = intval($p['id'] ?? 0);
            $cat_id = intval($p['category_id'] ?? 0);
            $cat_name = $conn->real_escape_string($p['category_name'] ?? '');
            $name = $conn->real_escape_string($p['name'] ?? '');
            $image = $conn->real_escape_string($p['image'] ?? '');
            $short_desc = $conn->real_escape_string($p['short_desc'] ?? '');
            $status = $conn->real_escape_string($p['status'] ?? 'Active');
            $specs = $conn->real_escape_string(json_encode($p['specs'] ?? []));

            if ($id > 0 && !empty($name)) {
                $check = $conn->query("SELECT id FROM products WHERE id = $id");
                if ($check && $check->num_rows == 0) {
                    $sql = "INSERT INTO products (id, category_id, category_name, name, image, short_desc, status, specs) 
                            VALUES ($id, $cat_id, '$cat_name', '$name', '$image', '$short_desc', '$status', '$specs')";
                    if ($conn->query($sql))
                        $migrated_count['products']++;
                }
            }
        }
    }
}

// 3. Migrate Enquiries
$enq_file = __DIR__ . '/data/enquiries.json';
if (file_exists($enq_file)) {
    $enqs = json_decode(file_get_contents($enq_file), true);
    if (is_array($enqs)) {
        foreach ($enqs as $e) {
            $id = intval($e['id'] ?? 0);
            $name = $conn->real_escape_string($e['name'] ?? '');
            $company = $conn->real_escape_string($e['company'] ?? '');
            $email = $conn->real_escape_string($e['email'] ?? '');
            $phone = $conn->real_escape_string($e['phone'] ?? '');
            $product = $conn->real_escape_string($e['product'] ?? '');
            $message = $conn->real_escape_string($e['message'] ?? '');
            $status = $conn->real_escape_string($e['status'] ?? 'New');
            $date = $conn->real_escape_string($e['date'] ?? date('Y-m-d H:i:s'));

            if ($id > 0 && !empty($name)) {
                $check = $conn->query("SELECT id FROM enquiries WHERE id = $id");
                if ($check && $check->num_rows == 0) {
                    $sql = "INSERT INTO enquiries (id, name, company, email, phone, product, message, status, created_at) 
                            VALUES ($id, '$name', '$company', '$email', '$phone', '$product', '$message', '$status', '$date')";
                    if ($conn->query($sql))
                        $migrated_count['enquiries']++;
                }
            }
        }
    }
}

// 4. Migrate Admin Credentials
$cred_file = __DIR__ . '/data/credentials.json';
$username = 'admin';
$password_hash = password_hash('admin123', PASSWORD_DEFAULT);

if (file_exists($cred_file)) {
    $cred = json_decode(file_get_contents($cred_file), true);
    if (!empty($cred['username']))
        $username = $cred['username'];
    if (!empty($cred['password']))
        $password_hash = $cred['password'];
}

$check_user = $conn->query("SELECT id FROM admin_users WHERE id = 1");
if ($check_user && $check_user->num_rows == 0) {
    $user_stmt = $conn->prepare("INSERT INTO admin_users (id, username, password) VALUES (1, ?, ?)");
    $user_stmt->bind_param("ss", $username, $password_hash);
    $user_stmt->execute();
    $migrated_count['admin_users']++;
}

return $migrated_count;
?>
