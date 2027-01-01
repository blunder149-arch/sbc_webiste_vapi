<?php
require_once 'auth.php';
check_admin_auth();
require_once __DIR__ . '/includes/db.php';

$page_title = "Products Management | Shree Balaji Corporation Admin";
$conn = get_db_connection();

function get_admin_image_url($filename) {
    if (empty($filename)) return '../images/fav.svg';
    if (strpos($filename, 'http://') === 0 || strpos($filename, 'https://') === 0) return $filename;
    return '../media/product/' . ltrim($filename, '/');
}

function process_and_resize_image($file_tmp, $orig_name, $max_width = 1000, $max_height = 1000) {
    if (empty($file_tmp) || empty($orig_name)) return false;
    $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
    if (!in_array($ext, $allowed)) return false;

    $file_name = rand(100000000, 999999999) . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $orig_name);
    $upload_dir = __DIR__ . '/../media/product/';
    if (!is_dir($upload_dir)) {
        @mkdir($upload_dir, 0777, true);
    }
    $target_file = $upload_dir . $file_name;

    if (extension_loaded('gd') && function_exists('getimagesize') && in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
        list($width, $height, $type) = @getimagesize($file_tmp);
        if ($width > 0 && $height > 0) {
            $src_img = null;
            if ($type == IMAGETYPE_JPEG && function_exists('imagecreatefromjpeg')) $src_img = @imagecreatefromjpeg($file_tmp);
            elseif ($type == IMAGETYPE_PNG && function_exists('imagecreatefrompng')) $src_img = @imagecreatefrompng($file_tmp);
            elseif ($type == IMAGETYPE_WEBP && function_exists('imagecreatefromwebp')) $src_img = @imagecreatefromwebp($file_tmp);

            if ($src_img) {
                $scale = min($max_width / $width, $max_height / $height, 1.0);
                $new_w = round($width * $scale);
                $new_h = round($height * $scale);

                $dst_img = imagecreatetruecolor($new_w, $new_h);
                if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_WEBP) {
                    imagealphablending($dst_img, false);
                    imagesavealpha($dst_img, true);
                    $transparent = imagecolorallocatealpha($dst_img, 255, 255, 255, 127);
                    imagefilledrectangle($dst_img, 0, 0, $new_w, $new_h, $transparent);
                }

                imagecopyresampled($dst_img, $src_img, 0, 0, 0, 0, $new_w, $new_h, $width, $height);

                if ($type == IMAGETYPE_JPEG) imagejpeg($dst_img, $target_file, 85);
                elseif ($type == IMAGETYPE_PNG) imagepng($dst_img, $target_file, 6);
                elseif ($type == IMAGETYPE_WEBP) imagewebp($dst_img, $target_file, 85);

                imagedestroy($src_img);
                imagedestroy($dst_img);
                return $file_name;
            }
        }
    }

    if (@move_uploaded_file($file_tmp, $target_file)) {
        return $file_name;
    }
    if (@copy($file_tmp, $target_file)) {
        @unlink($file_tmp);
        return $file_name;
    }
    return false;
}

/**
 * Format plain paragraph text into clean SBC frontend HTML (<p align="justify">...)
 */
function format_plain_paragraph_html($text) {
    $text = trim($text);
    if ($text === '') return '';
    if ($text !== strip_tags($text)) return $text;
    $paragraphs = preg_split('/\r?\n\s*\r?\n/', $text);
    $html = '';
    foreach ($paragraphs as $p) {
        $p = trim($p);
        if ($p !== '') {
            $html .= '<p align="justify">' . nl2br(htmlspecialchars($p, ENT_QUOTES, 'UTF-8')) . '</p>';
        }
    }
    return $html;
}

/**
 * Build SBC frontend section HTML from plain paragraph + label/value rows
 */
function build_section_html($plain_text, $labels, $values, $heading_title) {
    $html = format_plain_paragraph_html($plain_text);
    $items_html = '';
    if (is_array($labels) && is_array($values)) {
        for ($i = 0; $i < count($labels); $i++) {
            $lbl = trim($labels[$i] ?? '');
            $val = trim($values[$i] ?? '');
            if ($lbl !== '' && $val !== '') {
                $items_html .= '<li><i class="icon-ok-5 cmt-textcolor-skincolor"></i><span class="cmt-list-li-content"><b>' . htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8') . '</b> : ' . htmlspecialchars($val, ENT_QUOTES, 'UTF-8') . '</span></li>';
            } elseif ($val !== '' || $lbl !== '') {
                $text = $lbl !== '' ? $lbl : $val;
                $items_html .= '<li><i class="icon-ok-5 cmt-textcolor-skincolor"></i><span class="cmt-list-li-content">' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</span></li>';
            }
        }
    }
    if ($items_html !== '') {
        $html .= '<h5 class="mb-10">' . htmlspecialchars($heading_title, ENT_QUOTES, 'UTF-8') . '</h5><ul class="cmt-list cmt-list-style-icon">' . $items_html . '</ul>';
    }
    return $html === '' ? '_' : $html;
}

/**
 * Extract plain paragraph + list rows from an SBC HTML section (without mixing short_desc and description)
 */
function parse_sbc_html_for_edit($html) {
    $html = trim((string)$html);
    if ($html === '' || $html === '_' || $html === '-') {
        return ['plain' => '', 'rows' => []];
    }

    $rows = [];
    $plain_source = $html;

    if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $html, $matches)) {
        foreach ($matches[1] as $li) {
            $clean = trim(html_entity_decode(strip_tags($li), ENT_QUOTES, 'UTF-8'));
            $clean = preg_replace('/\s+/', ' ', $clean);
            if ($clean === '') continue;
            if (strpos($clean, ':') !== false) {
                list($k, $v) = explode(':', $clean, 2);
                $rows[] = ['label' => trim($k), 'value' => trim($v)];
            } elseif (strpos($clean, ' - ') !== false) {
                list($k, $v) = explode(' - ', $clean, 2);
                $rows[] = ['label' => trim($k), 'value' => trim($v)];
            } else {
                $rows[] = ['label' => '', 'value' => $clean];
            }
        }
        $plain_source = preg_replace('/<ul[^>]*>.*?<\/ul>/is', '', $plain_source);
        $plain_source = preg_replace('/<h[1-6][^>]*>.*?<\/h[1-6]>/is', '', $plain_source);
    }

    $plain = trim(html_entity_decode(strip_tags(str_ireplace(['<br>', '<br/>', '<br />', '</p>'], ["\n", "\n", "\n", "\n\n"], $plain_source)), ENT_QUOTES, 'UTF-8'));
    $plain = preg_replace("/\n{3,}/", "\n\n", $plain);

    return ['plain' => $plain, 'rows' => $rows];
}

function sync_products_json($conn) {
    $res = $conn->query("SELECT p.*, c.categories as category_name FROM product p LEFT JOIN categories c ON p.categories_id = c.id ORDER BY p.id DESC");
    $prods = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $prods[] = [
                'id' => intval($row['id']),
                'category_id' => intval($row['categories_id']),
                'category_name' => $row['category_name'] ?? '',
                'name' => $row['name'],
                'image' => $row['image'],
                'status' => intval($row['status']) === 1 ? 'Active' : 'Inactive'
            ];
        }
    }
    @file_put_contents(__DIR__ . '/data/products.json', json_encode($prods, JSON_PRETTY_PRINT));
}

$success_message = "";
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $upload_image_name = "";
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $uploaded = process_and_resize_image($_FILES['product_image']['tmp_name'], $_FILES['product_image']['name'], 1000, 1000);
            if ($uploaded) {
                $upload_image_name = $uploaded;
            } else {
                $error_message = "Failed to process image. Please upload a valid JPG, PNG, WEBP, GIF or SVG.";
            }
        } else {
            $error_message = "Image upload failed (error code " . $_FILES['product_image']['error'] . ").";
        }
    }

    if (empty($error_message) && $action === 'add_product') {
        $name = trim($_POST['name'] ?? '');
        $categories_id = intval($_POST['category_id'] ?? 0);
        $short_desc = build_section_html($_POST['short_desc'] ?? '', $_POST['feature_label'] ?? [], $_POST['feature_value'] ?? [], 'Features');
        $description = build_section_html($_POST['description'] ?? '', $_POST['spec_label'] ?? [], $_POST['spec_value'] ?? [], 'Specifications');
        $meta_title = trim($_POST['meta_title'] ?? $name);
        $meta_desc = trim($_POST['meta_desc'] ?? '');
        $meta_keyword = trim($_POST['meta_keyword'] ?? '');
        $status = intval($_POST['status'] ?? 1);
        $best_seller = 0;
        $no1 = 0;

        if (!empty($name) && $categories_id > 0) {
            $stmt = $conn->prepare("INSERT INTO product (categories_id, name, image, short_desc, description, best_seller, meta_title, meta_desc, meta_keyword, status, no1) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssisssii", $categories_id, $name, $upload_image_name, $short_desc, $description, $best_seller, $meta_title, $meta_desc, $meta_keyword, $status, $no1);
            if ($stmt->execute()) {
                sync_products_json($conn);
                header("Location: products?msg=added");
                exit;
            } else {
                $error_message = "Database Error: " . $conn->error;
            }
        } else {
            $error_message = "Product name and category are required.";
        }
    }

    if (empty($error_message) && $action === 'edit_product') {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $categories_id = intval($_POST['category_id'] ?? 0);
        $short_desc = build_section_html($_POST['short_desc'] ?? '', $_POST['feature_label'] ?? [], $_POST['feature_value'] ?? [], 'Features');
        $description = build_section_html($_POST['description'] ?? '', $_POST['spec_label'] ?? [], $_POST['spec_value'] ?? [], 'Specifications');
        $meta_title = trim($_POST['meta_title'] ?? $name);
        $meta_desc = trim($_POST['meta_desc'] ?? '');
        $meta_keyword = trim($_POST['meta_keyword'] ?? '');
        $status = intval($_POST['status'] ?? 1);
        $best_seller = 0;
        $remove_image = isset($_POST['remove_product_image']) && $_POST['remove_product_image'] === '1';

        if ($id > 0 && !empty($name) && $categories_id > 0) {
            if (!empty($upload_image_name)) {
                $stmt = $conn->prepare("UPDATE product SET categories_id=?, name=?, image=?, short_desc=?, description=?, best_seller=?, meta_title=?, meta_desc=?, meta_keyword=?, status=? WHERE id=?");
                $stmt->bind_param("issssisssii", $categories_id, $name, $upload_image_name, $short_desc, $description, $best_seller, $meta_title, $meta_desc, $meta_keyword, $status, $id);
            } elseif ($remove_image) {
                $empty_img = '';
                $stmt = $conn->prepare("UPDATE product SET categories_id=?, name=?, image=?, short_desc=?, description=?, best_seller=?, meta_title=?, meta_desc=?, meta_keyword=?, status=? WHERE id=?");
                $stmt->bind_param("issssisssii", $categories_id, $name, $empty_img, $short_desc, $description, $best_seller, $meta_title, $meta_desc, $meta_keyword, $status, $id);
            } else {
                $stmt = $conn->prepare("UPDATE product SET categories_id=?, name=?, short_desc=?, description=?, best_seller=?, meta_title=?, meta_desc=?, meta_keyword=?, status=? WHERE id=?");
                $stmt->bind_param("isssisssii", $categories_id, $name, $short_desc, $description, $best_seller, $meta_title, $meta_desc, $meta_keyword, $status, $id);
            }
            if ($stmt->execute()) {
                sync_products_json($conn);
                header("Location: products?msg=updated");
                exit;
            } else {
                $error_message = "Database Error: " . $conn->error;
            }
        } else {
            $error_message = "Product name and category are required.";
        }
    }

    if ($action === 'delete_product') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM product WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                sync_products_json($conn);
                header("Location: products?msg=deleted");
                exit;
            }
        }
    }
}

// Load Categories
$categories = [];
$cat_res = $conn->query("SELECT id, categories FROM categories ORDER BY id ASC");
if ($cat_res) {
    while ($r = $cat_res->fetch_assoc()) {
        $categories[] = $r;
    }
}

// Load Products
$products = [];
$prod_res = $conn->query("SELECT p.*, c.categories as category_name FROM product p LEFT JOIN categories c ON p.categories_id = c.id ORDER BY p.id DESC");
if ($prod_res) {
    while ($r = $prod_res->fetch_assoc()) {
        $short_parsed = parse_sbc_html_for_edit($r['short_desc'] ?? '');
        $desc_parsed = parse_sbc_html_for_edit($r['description'] ?? '');
        $r['short_desc_plain'] = $short_parsed['plain'];
        $r['features'] = $short_parsed['rows'];
        $r['desc_plain'] = $desc_parsed['plain'];
        $r['specs'] = $desc_parsed['rows'];
        $products[] = $r;
    }
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'added') $success_message = "Product added successfully!";
    if ($_GET['msg'] === 'updated') $success_message = "Product updated successfully!";
    if ($_GET['msg'] === 'deleted') $success_message = "Product deleted successfully!";
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';
?>

<main class="glr-main-content">

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h1 class="fw-extrabold mb-1" style="font-size: 24px; color: var(--glr-dark);">Products Management</h1>
        </div>
        <button class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#addProductModal" style="background-color: var(--glr-primary); border: none; border-radius: 8px;">
            <i class="fa-solid fa-plus"></i> Add New Product
        </button>
    </div>

    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background-color: #e6f4ed; color: #0f6b3a;">
            <i class="fa-solid fa-circle-check me-2"></i> <?php echo htmlspecialchars($success_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo htmlspecialchars($error_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <div class="card-body p-0">
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="position-relative" style="min-width: 260px; max-width: 320px;">
                    <i class="fa-solid fa-magnifying-glass position-absolute text-muted" style="left: 14px; top: 50%; transform: translateY(-50%); font-size: 13px;"></i>
                    <input type="text" id="searchProductInput" class="form-control ps-5 py-2" placeholder="Search products by name..." style="border-radius: 10px; border: 1.5px solid #e2e8f0; font-size: 16px;">
                </div>
                <div class="d-flex align-items-center gap-2">
                    <select id="filterCategorySelect" class="form-select py-2" style="border-radius: 10px; border: 1.5px solid #e2e8f0; font-size: 15px; min-width: 220px;">
                        <option value="all">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo intval($cat['id']); ?>"><?php echo htmlspecialchars($cat['categories']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="productsTable">
                    <thead style="background-color: #ffffff; border-bottom: 1px solid #e2e8f0;">
                        <tr>
                            <th class="py-3 px-4 text-dark text-uppercase fw-bold" style="font-size: 15px;"># ID</th>
                            <th class="py-3 px-4 text-dark text-uppercase fw-bold" style="font-size: 15px;">Product</th>
                            <th class="py-3 px-4 text-dark text-uppercase fw-bold" style="font-size: 15px;">Category</th>
                            <th class="py-3 px-4 text-dark text-uppercase fw-bold text-center" style="font-size: 15px;">Status</th>
                            <th class="py-3 px-4 text-dark text-uppercase fw-bold text-end" style="font-size: 15px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-cube mb-2 text-danger" style="font-size: 32px;"></i>
                                    <p class="mb-0 fw-semibold">No products found.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($products as $prod): ?>
                                <tr class="product-row" data-cat-id="<?php echo intval($prod['categories_id']); ?>" style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="py-3 px-4 fw-medium text-secondary">#<?php echo intval($prod['id']); ?></td>
                                    <td class="py-3 px-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="<?php echo htmlspecialchars(get_admin_image_url($prod['image'])); ?>" alt="" style="width: 52px; height: 52px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                                            <div>
                                                <div class="fw-bold text-dark prod-name-text" style="font-size: 16px;"><?php echo htmlspecialchars($prod['name']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 fw-medium text-dark"><?php echo htmlspecialchars($prod['category_name'] ?? 'Uncategorized'); ?></td>
                                    <td class="py-3 px-4 text-center">
                                        <?php if (intval($prod['status']) === 1): ?>
                                            <span class="badge rounded-pill fw-semibold px-3 py-2" style="background-color: #d1fae5; color: #047857;">Active</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill fw-semibold px-3 py-2" style="background-color: #fee2e2; color: #b91c1c;">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-4 text-end">
                                        <div class="d-inline-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-primary fw-semibold px-3 py-1.5"
                                                data-bs-toggle="modal" data-bs-target="#editProductModal"
                                                data-product='<?php echo htmlspecialchars(json_encode([
                                                    'id' => $prod['id'],
                                                    'name' => $prod['name'],
                                                    'categories_id' => $prod['categories_id'],
                                                    'has_image' => !empty($prod['image']),
                                                    'image_url' => get_admin_image_url($prod['image']),
                                                    'status' => $prod['status'],
                                                    'short_desc_plain' => $prod['short_desc_plain'],
                                                    'features' => $prod['features'],
                                                    'desc_plain' => $prod['desc_plain'],
                                                    'specs' => $prod['specs'],
                                                    'meta_title' => $prod['meta_title'],
                                                    'meta_desc' => $prod['meta_desc'],
                                                    'meta_keyword' => $prod['meta_keyword'],
                                                ]), ENT_QUOTES, 'UTF-8'); ?>'
                                                onclick="openEditProduct(this)">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                            </button>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                                <input type="hidden" name="action" value="delete_product">
                                                <input type="hidden" name="id" value="<?php echo intval($prod['id']); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold px-3 py-1.5">
                                                    <i class="fa-solid fa-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 p-3 border-top">
                <div id="productPaginationInfo" class="text-muted fw-semibold" style="font-size: 15px;">Showing products</div>
                <div id="productPaginationNav"></div>
            </div>
        </div>
    </div>
</main>

<!-- Modal: Add Product -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 18px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.2); max-height: 90vh;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-extrabold" style="color: var(--glr-dark);">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="products" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_product">
                <div class="modal-body py-3" style="overflow-y: auto; max-height: calc(90vh - 130px);">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control py-2" placeholder="e.g. Revo DA Bag Closer Machine" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select py-2" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo intval($cat['id']); ?>"><?php echo htmlspecialchars($cat['categories']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Image</label>
                            <div class="d-flex align-items-center gap-2">
                                <img id="add_prod_img_preview" src="../images/fav.svg" alt="Selected Product Image" class="d-none" style="width: 44px; height: 44px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; flex-shrink: 0;">
                                <input type="file" name="product_image" id="add_prod_image_input" class="form-control py-2" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select py-2">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- SECTION 1: MAIN PRODUCT OVERVIEW & FEATURES (Visible Above "Read more...") -->
                        <div class="col-12 mt-3">
                            <div class="p-3 bg-light" style="border-radius: 12px; border: 1px solid #e2e8f0;">
                                <h6 class="fw-bold mb-2" style="color: #0B2A59;"><i class="fa-solid fa-align-left me-1"></i> Main Product Overview (Visible Directly)</h6>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Short Description (Paragraph)</label>
                                    <textarea name="short_desc" class="form-control" rows="2" placeholder="Write product overview paragraph..."></textarea>
                                </div>
                                <label class="form-label fw-semibold">Features / Highlights (Bullet Points)</label>
                                <div id="addFeatureRowsContainer" class="d-flex flex-column gap-2 mb-2">
                                    <div class="spec-row-item d-flex align-items-center gap-2">
                                        <div class="flex-grow-1">
                                            <input type="text" name="feature_label[]" class="form-control py-2" placeholder="Label (Optional, e.g. Brand)" style="border-radius: 10px; font-size: 13.5px;">
                                        </div>
                                        <div class="flex-grow-1">
                                            <input type="text" name="feature_value[]" class="form-control py-2" placeholder="Feature / Value (e.g. Easy to use)" style="border-radius: 10px; font-size: 13.5px;">
                                        </div>
                                        <button type="button" class="btn btn-danger btn-sm px-3 remove-spec-row-btn" style="border-radius: 10px; height: 38px; font-weight: 700;" title="Remove Row">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm fw-bold px-3 py-2 btn-add-row d-inline-flex align-items-center gap-2" data-container="addFeatureRowsContainer" data-prefix="feature" style="border-radius: 10px; background-color: #0B2A59; color: #ffffff; font-size: 13px; border: none;">
                                    <i class="fa-solid fa-plus"></i> Add More Feature
                                </button>
                            </div>
                        </div>

                        <!-- SECTION 2: READ MORE ACCORDION (Specifications & Details) -->
                        <div class="col-12 mt-3">
                            <div class="p-3 bg-light" style="border-radius: 12px; border: 1px solid #e2e8f0;">
                                <h6 class="fw-bold mb-2" style="color: #0B2A59;"><i class="fa-solid fa-list-check me-1"></i> "Read More..." Section (Specifications)</h6>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Additional Details (Optional Paragraph)</label>
                                    <textarea name="description" class="form-control" rows="2" placeholder="Write extra details paragraph..."></textarea>
                                </div>
                                <label class="form-label fw-semibold">Specifications (Label &amp; Value)</label>
                                <div id="addSpecRowsContainer" class="d-flex flex-column gap-2 mb-2">
                                    <div class="spec-row-item d-flex align-items-center gap-2">
                                        <div class="flex-grow-1">
                                            <input type="text" name="spec_label[]" class="form-control py-2" placeholder="Label (e.g. Sewing Speed)" style="border-radius: 10px; font-size: 13.5px;">
                                        </div>
                                        <div class="flex-grow-1">
                                            <input type="text" name="spec_value[]" class="form-control py-2" placeholder="Value (e.g. 1600 - 1800 stitches/min)" style="border-radius: 10px; font-size: 13.5px;">
                                        </div>
                                        <button type="button" class="btn btn-danger btn-sm px-3 remove-spec-row-btn" style="border-radius: 10px; height: 38px; font-weight: 700;" title="Remove Row">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm fw-bold px-3 py-2 btn-add-row d-inline-flex align-items-center gap-2" data-container="addSpecRowsContainer" data-prefix="spec" style="border-radius: 10px; background-color: #0B2A59; color: #ffffff; font-size: 13px; border: none;">
                                    <i class="fa-solid fa-plus"></i> Add More Specification
                                </button>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Meta Description</label>
                            <input type="text" name="meta_desc" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Meta Keywords</label>
                            <input type="text" name="meta_keyword" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light fw-bold border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4" style="background-color: var(--glr-red); border: none;">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Product -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 18px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.2); max-height: 90vh;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-extrabold" style="color: var(--glr-dark);">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="products" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit_product">
                <input type="hidden" name="id" id="edit_prod_id">
                <div class="modal-body py-3" style="overflow-y: auto; max-height: calc(90vh - 130px);">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_prod_name" class="form-control py-2" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="edit_prod_cat" class="form-select py-2" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo intval($cat['id']); ?>"><?php echo htmlspecialchars($cat['categories']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Replace Image (Optional)</label>
                            <input type="hidden" name="remove_product_image" id="edit_remove_product_image" value="0">
                            <div class="d-flex align-items-center gap-2">
                                <div id="edit_prod_img_wrap" class="position-relative flex-shrink-0" style="width: 46px; height: 46px;">
                                    <img id="edit_prod_img_preview" src="../images/fav.svg" alt="Current Product Image" style="width: 46px; height: 46px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; display: block;">
                                    <button type="button" id="edit_remove_img_btn" title="Remove Image" style="position: absolute; top: -6px; right: -6px; width: 18px; height: 18px; border-radius: 50%; border: none; background: #dc3545; color: #fff; font-size: 11px; line-height: 1; display: flex; align-items: center; justify-content: center; padding: 0; cursor: pointer; box-shadow: 0 1px 4px rgba(0,0,0,0.25);">&times;</button>
                                </div>
                                <input type="file" name="product_image" id="edit_prod_image_input" class="form-control py-2" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" id="edit_prod_status" class="form-select py-2">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- SECTION 1: MAIN PRODUCT OVERVIEW & FEATURES -->
                        <div class="col-12 mt-3">
                            <div class="p-3 bg-light" style="border-radius: 12px; border: 1px solid #e2e8f0;">
                                <h6 class="fw-bold mb-2" style="color: #0B2A59;"><i class="fa-solid fa-align-left me-1"></i> Main Product Overview (Visible Directly)</h6>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Short Description (Paragraph)</label>
                                    <textarea name="short_desc" id="edit_prod_short_desc" class="form-control" rows="2" placeholder="Write product overview paragraph..."></textarea>
                                </div>
                                <label class="form-label fw-semibold">Features / Highlights (Bullet Points)</label>
                                <div id="editFeatureRowsContainer" class="d-flex flex-column gap-2 mb-2"></div>
                                <button type="button" class="btn btn-sm fw-bold px-3 py-2 btn-add-row d-inline-flex align-items-center gap-2" data-container="editFeatureRowsContainer" data-prefix="feature" style="border-radius: 10px; background-color: #0B2A59; color: #ffffff; font-size: 13px; border: none;">
                                    <i class="fa-solid fa-plus"></i> Add More Feature
                                </button>
                            </div>
                        </div>

                        <!-- SECTION 2: READ MORE ACCORDION (Specifications & Details) -->
                        <div class="col-12 mt-3">
                            <div class="p-3 bg-light" style="border-radius: 12px; border: 1px solid #e2e8f0;">
                                <h6 class="fw-bold mb-2" style="color: #0B2A59;"><i class="fa-solid fa-list-check me-1"></i> "Read More..." Section (Specifications)</h6>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Additional Details (Optional Paragraph)</label>
                                    <textarea name="description" id="edit_prod_desc" class="form-control" rows="2" placeholder="Write extra details paragraph..."></textarea>
                                </div>
                                <label class="form-label fw-semibold">Specifications (Label &amp; Value)</label>
                                <div id="editSpecRowsContainer" class="d-flex flex-column gap-2 mb-2"></div>
                                <button type="button" class="btn btn-sm fw-bold px-3 py-2 btn-add-row d-inline-flex align-items-center gap-2" data-container="editSpecRowsContainer" data-prefix="spec" style="border-radius: 10px; background-color: #0B2A59; color: #ffffff; font-size: 13px; border: none;">
                                    <i class="fa-solid fa-plus"></i> Add More Specification
                                </button>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Meta Title</label>
                            <input type="text" name="meta_title" id="edit_prod_meta_title" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Meta Description</label>
                            <input type="text" name="meta_desc" id="edit_prod_meta_desc" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Meta Keywords</label>
                            <input type="text" name="meta_keyword" id="edit_prod_meta_keyword" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light fw-bold border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4" style="background-color: var(--glr-red); border: none;">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function createRowHtml(prefix, label = '', value = '') {
    const lblPlaceholder = prefix === 'feature' ? 'Label (Optional, e.g. Brand)' : 'Label (e.g. Sewing Speed)';
    const valPlaceholder = prefix === 'feature' ? 'Feature / Value (e.g. Easy to use)' : 'Value (e.g. 1600 - 1800 stitches/min)';
    const div = document.createElement('div');
    div.className = 'spec-row-item d-flex align-items-center gap-2';
    div.innerHTML = `
        <div class="flex-grow-1">
            <input type="text" name="${prefix}_label[]" class="form-control py-2" placeholder="${lblPlaceholder}" style="border-radius: 10px; font-size: 13.5px;">
        </div>
        <div class="flex-grow-1">
            <input type="text" name="${prefix}_value[]" class="form-control py-2" placeholder="${valPlaceholder}" style="border-radius: 10px; font-size: 13.5px;">
        </div>
        <button type="button" class="btn btn-danger btn-sm px-3 remove-spec-row-btn" style="border-radius: 10px; height: 38px; font-weight: 700;" title="Remove Row">
            <i class="fa-solid fa-xmark"></i>
        </button>
    `;
    div.querySelector(`input[name="${prefix}_label[]"]`).value = label;
    div.querySelector(`input[name="${prefix}_value[]"]`).value = value;
    return div;
}

function openEditProduct(btn) {
    const prod = JSON.parse(btn.getAttribute('data-product'));
    document.getElementById('edit_prod_id').value = prod.id || '';
    document.getElementById('edit_prod_name').value = prod.name || '';
    document.getElementById('edit_prod_cat').value = prod.categories_id || '';
    document.getElementById('edit_prod_status').value = prod.status !== undefined ? prod.status : '1';
    const previewImg = document.getElementById('edit_prod_img_preview');
    const previewWrap = document.getElementById('edit_prod_img_wrap');
    const removeInput = document.getElementById('edit_remove_product_image');
    if (removeInput) removeInput.value = '0';
    if (previewImg && previewWrap) {
        if (prod.has_image) {
            previewImg.src = prod.image_url || '../images/fav.svg';
            previewWrap.classList.remove('d-none');
        } else {
            previewImg.src = '../images/fav.svg';
            previewWrap.classList.add('d-none');
        }
    }
    const fileInput = document.getElementById('edit_prod_image_input');
    if (fileInput) fileInput.value = '';
    document.getElementById('edit_prod_short_desc').value = prod.short_desc_plain || '';
    document.getElementById('edit_prod_desc').value = prod.desc_plain || '';
    document.getElementById('edit_prod_meta_title').value = prod.meta_title || '';
    document.getElementById('edit_prod_meta_desc').value = prod.meta_desc || '';
    document.getElementById('edit_prod_meta_keyword').value = prod.meta_keyword || '';

    const featContainer = document.getElementById('editFeatureRowsContainer');
    featContainer.innerHTML = '';
    const features = prod.features || [];
    if (features.length > 0) {
        features.forEach(f => featContainer.appendChild(createRowHtml('feature', f.label || '', f.value || '')));
    } else {
        featContainer.appendChild(createRowHtml('feature'));
    }

    const specContainer = document.getElementById('editSpecRowsContainer');
    specContainer.innerHTML = '';
    const specs = prod.specs || [];
    if (specs.length > 0) {
        specs.forEach(s => specContainer.appendChild(createRowHtml('spec', s.label || '', s.value || '')));
    } else {
        specContainer.appendChild(createRowHtml('spec'));
    }
}

document.addEventListener("DOMContentLoaded", function () {
    function bindImagePreview(inputId, imgId, wrapId, removeInputId) {
        const inp = document.getElementById(inputId);
        const img = document.getElementById(imgId);
        const wrap = wrapId ? document.getElementById(wrapId) : null;
        const rem = removeInputId ? document.getElementById(removeInputId) : null;
        if (inp && img) {
            inp.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        img.src = e.target.result;
                        img.classList.remove('d-none');
                        if (wrap) wrap.classList.remove('d-none');
                        if (rem) rem.value = '0';
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    }
    bindImagePreview('add_prod_image_input', 'add_prod_img_preview');
    bindImagePreview('edit_prod_image_input', 'edit_prod_img_preview', 'edit_prod_img_wrap', 'edit_remove_product_image');

    const editRemoveImgBtn = document.getElementById('edit_remove_img_btn');
    if (editRemoveImgBtn) {
        editRemoveImgBtn.addEventListener('click', function () {
            const wrap = document.getElementById('edit_prod_img_wrap');
            const rem = document.getElementById('edit_remove_product_image');
            const inp = document.getElementById('edit_prod_image_input');
            if (wrap) wrap.classList.add('d-none');
            if (rem) rem.value = '1';
            if (inp) inp.value = '';
        });
    }
    document.querySelectorAll('.btn-add-row').forEach(btn => {
        btn.addEventListener('click', function () {
            const container = document.getElementById(this.getAttribute('data-container'));
            const prefix = this.getAttribute('data-prefix') || 'spec';
            if (container) container.appendChild(createRowHtml(prefix));
        });
    });

    document.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.remove-spec-row-btn');
        if (removeBtn) {
            const row = removeBtn.closest('.spec-row-item');
            const container = row.parentElement;
            if (container.querySelectorAll('.spec-row-item').length > 1) {
                row.remove();
            } else {
                row.querySelectorAll('input').forEach(inp => inp.value = '');
            }
        }
    });

    const itemsPerPage = 10;
    let currentPage = 1;
    const rows = Array.from(document.querySelectorAll("#productsTable tbody tr.product-row"));
    let filtered = [...rows];
    const searchInput = document.getElementById("searchProductInput");
    const catSelect = document.getElementById("filterCategorySelect");
    const infoEl = document.getElementById("productPaginationInfo");
    const navEl = document.getElementById("productPaginationNav");

    function applyFilter() {
        const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const cat = catSelect ? catSelect.value : 'all';
        filtered = rows.filter(r => {
            const nameMatch = r.querySelector('.prod-name-text').textContent.toLowerCase().includes(q);
            const catMatch = (cat === 'all') || (r.getAttribute('data-cat-id') === cat);
            return nameMatch && catMatch;
        });
        currentPage = 1;
        render();
    }

    function render() {
        const total = filtered.length;
        const pages = Math.ceil(total / itemsPerPage) || 1;
        if (currentPage > pages) currentPage = pages;
        const start = (currentPage - 1) * itemsPerPage;
        const end = Math.min(start + itemsPerPage, total);

        rows.forEach(r => r.style.display = "none");
        for (let i = start; i < end; i++) {
            filtered[i].style.display = "";
        }

        if (infoEl) infoEl.textContent = total === 0 ? "Showing 0 products" : `Showing ${start + 1} to ${end} of ${total} products`;
        if (navEl) {
            navEl.innerHTML = '';
            if (pages > 1) {
                const ul = document.createElement('ul');
                ul.className = 'pagination pagination-sm mb-0';
                for (let p = 1; p <= pages; p++) {
                    const li = document.createElement('li');
                    li.className = `page-item ${p === currentPage ? 'active' : ''}`;
                    const a = document.createElement('a');
                    a.className = 'page-link';
                    a.href = '#';
                    a.textContent = p;
                    a.onclick = (e) => { e.preventDefault(); currentPage = p; render(); };
                    li.appendChild(a);
                    ul.appendChild(li);
                }
                navEl.appendChild(ul);
            }
        }
    }

    if (searchInput) searchInput.addEventListener('input', applyFilter);
    if (catSelect) catSelect.addEventListener('change', applyFilter);
    render();
});
</script>

<?php require_once 'includes/footer.php'; ?>
