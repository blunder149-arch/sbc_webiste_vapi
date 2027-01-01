<?php
require_once 'auth.php';
check_admin_auth();
require_once __DIR__ . '/includes/db.php';

$page_title = "Categories Management | Shree Balaji Corporation Admin";
$conn = get_db_connection();

$success_message = "";
$error_message = "";

function upload_category_image($file_key) {
    if (!isset($_FILES[$file_key]) || $_FILES[$file_key]['error'] !== UPLOAD_ERR_OK) {
        return '';
    }
    $ext = strtolower(pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'])) {
        return '';
    }
    $file_name = rand(100000000, 999999999) . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES[$file_key]['name']);
    $upload_dir = __DIR__ . '/../media/product/';
    if (!is_dir($upload_dir)) {
        @mkdir($upload_dir, 0777, true);
    }
    if (@move_uploaded_file($_FILES[$file_key]['tmp_name'], $upload_dir . $file_name)) {
        return $file_name;
    }
    return '';
}

// Handle Form Submissions (Add, Edit, Delete via sbc_db)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_category') {
        $name = trim($_POST['name'] ?? '');
        $status = intval($_POST['status'] ?? 1);
        $meta_title = trim($_POST['meta_title'] ?? '');
        $meta_desc = trim($_POST['meta_desc'] ?? '');
        $meta_keyword = trim($_POST['meta_keyword'] ?? '');
        $image = upload_category_image('category_image');

        if (!empty($name)) {
            $stmt = $conn->prepare("INSERT INTO categories (categories, status, image, meta_title, meta_desc, meta_keyword) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sissss", $name, $status, $image, $meta_title, $meta_desc, $meta_keyword);
            if ($stmt->execute()) {
                sync_categories_json($conn);
                header("Location: categories?msg=added");
                exit;
            } else {
                $error_message = "Database Error: " . $conn->error;
            }
        } else {
            $error_message = "Category name is required.";
        }
    }

    if ($action === 'edit_category') {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $status = intval($_POST['status'] ?? 1);
        $meta_title = trim($_POST['meta_title'] ?? '');
        $meta_desc = trim($_POST['meta_desc'] ?? '');
        $meta_keyword = trim($_POST['meta_keyword'] ?? '');
        $remove_image = isset($_POST['remove_category_image']) && $_POST['remove_category_image'] === '1';
        $new_image = upload_category_image('category_image');

        if ($id > 0 && !empty($name)) {
            if (!empty($new_image)) {
                $stmt = $conn->prepare("UPDATE categories SET categories = ?, status = ?, image = ?, meta_title = ?, meta_desc = ?, meta_keyword = ? WHERE id = ?");
                $stmt->bind_param("sissssi", $name, $status, $new_image, $meta_title, $meta_desc, $meta_keyword, $id);
            } elseif ($remove_image) {
                $empty_img = '';
                $stmt = $conn->prepare("UPDATE categories SET categories = ?, status = ?, image = ?, meta_title = ?, meta_desc = ?, meta_keyword = ? WHERE id = ?");
                $stmt->bind_param("sissssi", $name, $status, $empty_img, $meta_title, $meta_desc, $meta_keyword, $id);
            } else {
                $stmt = $conn->prepare("UPDATE categories SET categories = ?, status = ?, meta_title = ?, meta_desc = ?, meta_keyword = ? WHERE id = ?");
                $stmt->bind_param("sisssi", $name, $status, $meta_title, $meta_desc, $meta_keyword, $id);
            }
            if ($stmt->execute()) {
                sync_categories_json($conn);
                header("Location: categories?msg=updated");
                exit;
            }
        }
    }

    if ($action === 'delete_category') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                sync_categories_json($conn);
                header("Location: categories?msg=deleted");
                exit;
            }
        }
    }
}

// Function to keep JSON file in sync
function sync_categories_json($conn) {
    $res = $conn->query("SELECT * FROM categories ORDER BY id ASC");
    $cats = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $cats[] = [
                'id' => intval($row['id']),
                'name' => $row['categories'],
                'status' => intval($row['status']) === 1 ? 'Active' : 'Inactive',
                'image' => $row['image'] ?? ''
            ];
        }
    }
    @file_put_contents(__DIR__ . '/data/categories.json', json_encode($cats, JSON_PRETTY_PRINT));
}

// Load Categories from sbc_db
$categories = [];
$cat_res = $conn->query("SELECT * FROM categories ORDER BY id ASC");
if ($cat_res) {
    while ($row = $cat_res->fetch_assoc()) {
        $categories[] = [
            'id' => intval($row['id']),
            'name' => $row['categories'],
            'status' => intval($row['status']),
            'image' => $row['image'] ?? '',
            'meta_title' => $row['meta_title'] ?? '',
            'meta_desc' => $row['meta_desc'] ?? '',
            'meta_keyword' => $row['meta_keyword'] ?? ''
        ];
    }
}

// Calculate product counts per category
$product_counts = [];
$p_count_res = $conn->query("SELECT categories_id, COUNT(*) as total FROM product GROUP BY categories_id");
if ($p_count_res) {
    while ($row = $p_count_res->fetch_assoc()) {
        $product_counts[intval($row['categories_id'])] = intval($row['total']);
    }
}

// Check Success Message
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'added') $success_message = "Category created successfully!";
    if ($_GET['msg'] === 'updated') $success_message = "Category updated successfully!";
    if ($_GET['msg'] === 'deleted') $success_message = "Category deleted successfully!";
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';
?>

<main class="glr-main-content">

    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-extrabold mb-1" style="font-size: 24px; color: var(--glr-dark);">Categories Management</h1>
        </div>
        <button class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#addCategoryModal" style="background-color: var(--glr-primary); border: none; border-radius: 8px;">
            <i class="fa-solid fa-plus"></i> Add New Category
        </button>
    </div>

    <!-- Alert Notifications -->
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

    <!-- Categories Table Card -->
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <div class="card-body p-0">
            <!-- Table Search Bar -->
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="position-relative" style="min-width: 260px; max-width: 320px;">
                    <i class="fa-solid fa-magnifying-glass position-absolute text-muted" style="left: 14px; top: 50%; transform: translateY(-50%); font-size: 13px;"></i>
                    <input type="text" id="searchCategoryInput" class="form-control ps-5 py-2" placeholder="Search category by name..." style="border-radius: 10px; border: 1.5px solid #e2e8f0; font-size: 16px;">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="categoriesTable">
                    <thead style="background-color: #ffffff; border-bottom: 1px solid #e2e8f0;">
                        <tr>
                            <th class="py-3.5 px-4 text-dark text-uppercase fw-bold" style="font-size: 16px; letter-spacing: 0.5px;"># ID</th>
                            <th class="py-3.5 px-4 text-dark text-uppercase fw-bold" style="font-size: 16px; letter-spacing: 0.5px;">Category Name</th>
                            <th class="py-3.5 px-4 text-dark text-uppercase fw-bold text-center" style="font-size: 16px; letter-spacing: 0.5px;">Total Products</th>
                            <th class="py-3.5 px-4 text-dark text-uppercase fw-bold text-center" style="font-size: 16px; letter-spacing: 0.5px;">Status</th>
                            <th class="py-3.5 px-4 text-dark text-uppercase fw-bold text-end" style="font-size: 16px; letter-spacing: 0.5px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open mb-2 text-danger" style="font-size: 32px;"></i>
                                    <p class="mb-0 fw-semibold" style="font-size: 16px;">No categories found. Click "Add New Category" to create one.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $cat): 
                                $cat_id = $cat['id'];
                                $cat_products = $product_counts[$cat_id] ?? 0;
                            ?>
                                <tr class="category-row" style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="py-3.5 px-4 fw-medium text-secondary" style="font-size: 16px;">#<?php echo $cat['id']; ?></td>
                                    <td class="py-3.5 px-4 fw-semibold text-dark cat-name-text" style="font-size: 16px;">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="badge bg-white text-dark border border-secondary-subtle px-3 py-2 fw-semibold shadow-xs" style="font-size: 16px; border-radius: 8px;">
                                            <i class="fa-solid fa-box text-danger me-1.5"></i> <?php echo $cat_products; ?> Items
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <?php if ($cat['status'] === 1): ?>
                                            <span class="badge rounded-pill fw-semibold px-3 py-2" style="font-size: 16px; background-color: #d1fae5; color: #047857;">Active</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill fw-semibold px-3 py-2" style="font-size: 16px; background-color: #fee2e2; color: #b91c1c;">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 px-4 text-end">
                                        <div class="d-inline-flex gap-2">
                                            <button class="btn btn-sm btn-outline-primary fw-semibold px-3 py-1.5" 
                                                    style="font-size: 16px; border-radius: 6px; border-width: 1.5px;"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editCategoryModal"
                                                    data-id="<?php echo $cat['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($cat['name']); ?>"
                                                    data-status="<?php echo $cat['status']; ?>"
                                                    data-image="<?php echo htmlspecialchars($cat['image'] ?? ''); ?>"
                                                    data-meta-title="<?php echo htmlspecialchars($cat['meta_title'] ?? ''); ?>"
                                                    data-meta-desc="<?php echo htmlspecialchars($cat['meta_desc'] ?? ''); ?>"
                                                    data-meta-keyword="<?php echo htmlspecialchars($cat['meta_keyword'] ?? ''); ?>"
                                                    onclick="editCategory(this)">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                            </button>

                                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete category \'<?php echo htmlspecialchars(addslashes($cat['name'])); ?>\'?');">
                                                <input type="hidden" name="action" value="delete_category">
                                                <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold px-3 py-1.5" style="font-size: 16px; border-radius: 6px; border-width: 1.5px;">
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

            <!-- Pagination Controls Footer -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 p-3 border-top" id="categoryPaginationWrapper">
                <div id="categoryPaginationInfo" class="text-muted fw-semibold" style="font-size: 15px;">
                    Showing categories
                </div>
                <div id="categoryPaginationNav">
                    <!-- Pagination buttons dynamically rendered via JS -->
                </div>
            </div>
        </div>
    </div>

</main>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-0 pb-0" style="padding: 24px 24px 0;">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-folder-plus text-danger me-2"></i> Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="categories" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_category">
                <div class="modal-body" style="padding: 24px;">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark" style="font-size: 14px;">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Bag Closer Machine" required style="font-size: 15px; border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark" style="font-size: 14px;">Category Image</label>
                        <input type="file" name="category_image" class="form-control" accept="image/*" style="font-size: 14.5px; border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark" style="font-size: 14px;">Status</label>
                        <select name="status" class="form-select" style="font-size: 15px; border-radius: 8px;">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <hr class="my-3" style="border-color: #e2e8f0;">
                    <h6 class="fw-bold text-dark mb-3" style="font-size: 15px;"><i class="fa-solid fa-globe text-danger me-2"></i> SEO Meta Details (Optional)</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary" style="font-size: 13.5px;">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" placeholder="e.g. Bag Closer Machine | Shree Balaji Corporation, Vapi" style="font-size: 14.5px; border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary" style="font-size: 13.5px;">Meta Description</label>
                        <textarea name="meta_desc" class="form-control" rows="3" placeholder="Brief SEO description of this category..." style="font-size: 14.5px; border-radius: 8px;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary" style="font-size: 13.5px;">Meta Keywords</label>
                        <input type="text" name="meta_keyword" class="form-control" placeholder="e.g. Bag Closer Machine, Portable Bag Closer, Vapi" style="font-size: 14.5px; border-radius: 8px;">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0" style="padding: 0 24px 24px;">
                    <button type="button" class="btn btn-light fw-bold px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4" style="background-color: var(--glr-red); border: none; border-radius: 8px;">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-0 pb-0" style="padding: 24px 24px 0;">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-pen-to-square text-danger me-2"></i> Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="categories" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit_category">
                <input type="hidden" name="id" id="edit_category_id">
                <div class="modal-body" style="padding: 24px;">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark" style="font-size: 14px;">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_category_name" class="form-control" required style="font-size: 15px; border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark" style="font-size: 14px;">Update Category Image (Optional)</label>
                        <input type="file" name="category_image" class="form-control" accept="image/*" style="font-size: 14.5px; border-radius: 8px;">
                    </div>
                    <div class="mb-3 d-none" id="edit_category_image_box">
                        <label class="form-label fw-bold text-dark" style="font-size: 14px;">Uploaded Category Image</label>
                        <div class="d-flex align-items-center justify-content-between p-2 border rounded-3 bg-light">
                            <img id="edit_category_img_preview" src="" alt="Category Image" style="width: 56px; height: 56px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
                            <div class="form-check m-0">
                                <input class="form-check-input" type="checkbox" name="remove_category_image" value="1" id="edit_remove_category_image">
                                <label class="form-check-label fw-bold text-danger" for="edit_remove_category_image" style="font-size: 14px; cursor: pointer;">
                                    <i class="fa-solid fa-trash me-1"></i> Remove Image
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark" style="font-size: 14px;">Status</label>
                        <select name="status" id="edit_category_status" class="form-select" style="font-size: 15px; border-radius: 8px;">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <hr class="my-3" style="border-color: #e2e8f0;">
                    <h6 class="fw-bold text-dark mb-3" style="font-size: 15px;"><i class="fa-solid fa-globe text-danger me-2"></i> SEO Meta Details (Optional)</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary" style="font-size: 13.5px;">Meta Title</label>
                        <input type="text" name="meta_title" id="edit_category_meta_title" class="form-control" placeholder="e.g. Bag Closer Machine | Shree Balaji Corporation, Vapi" style="font-size: 14.5px; border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary" style="font-size: 13.5px;">Meta Description</label>
                        <textarea name="meta_desc" id="edit_category_meta_desc" class="form-control" rows="3" placeholder="Brief SEO description of this category..." style="font-size: 14.5px; border-radius: 8px;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary" style="font-size: 13.5px;">Meta Keywords</label>
                        <input type="text" name="meta_keyword" id="edit_category_meta_keyword" class="form-control" placeholder="e.g. Bag Closer Machine, Portable Bag Closer, Vapi" style="font-size: 14.5px; border-radius: 8px;">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0" style="padding: 0 24px 24px;">
                    <button type="button" class="btn btn-light fw-bold px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4" style="background-color: var(--glr-red); border: none; border-radius: 8px;">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCategory(btn) {
    document.getElementById('edit_category_id').value = btn.getAttribute('data-id');
    document.getElementById('edit_category_name').value = btn.getAttribute('data-name');
    document.getElementById('edit_category_status').value = btn.getAttribute('data-status') || '1';
    document.getElementById('edit_category_meta_title').value = btn.getAttribute('data-meta-title') || '';
    document.getElementById('edit_category_meta_desc').value = btn.getAttribute('data-meta-desc') || '';
    document.getElementById('edit_category_meta_keyword').value = btn.getAttribute('data-meta-keyword') || '';

    const imgName = (btn.getAttribute('data-image') || '').trim();
    const imgBox = document.getElementById('edit_category_image_box');
    const imgPreview = document.getElementById('edit_category_img_preview');
    const removeCb = document.getElementById('edit_remove_category_image');
    if (removeCb) removeCb.checked = false;
    if (imgName !== '') {
        imgPreview.src = '../media/product/' + imgName;
        imgBox.classList.remove('d-none');
    } else {
        imgPreview.src = '';
        imgBox.classList.add('d-none');
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const itemsPerPage = 10;
    let currentPage = 1;

    const tableRows = Array.from(document.querySelectorAll("#categoriesTable tbody tr.category-row"));
    let filteredRows = [...tableRows];

    const searchInput = document.getElementById("searchCategoryInput");
    const paginationInfo = document.getElementById("categoryPaginationInfo");
    const paginationNav = document.getElementById("categoryPaginationNav");

    function renderPagination() {
        const totalItems = filteredRows.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage) || 1;

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, totalItems);

        tableRows.forEach(row => row.style.display = "none");

        if (totalItems > 0) {
            for (let i = startIndex; i < endIndex; i++) {
                if (filteredRows[i]) filteredRows[i].style.display = "";
            }
            if (paginationInfo) {
                paginationInfo.innerHTML = `Showing <strong class="text-dark">${startIndex + 1}</strong> to <strong class="text-dark">${endIndex}</strong> of <strong class="text-dark">${totalItems}</strong> categories`;
            }
        } else {
            if (paginationInfo) {
                paginationInfo.innerText = "No categories found";
            }
        }

        if (!paginationNav) return;

        if (totalPages <= 1) {
            paginationNav.innerHTML = '';
            return;
        }

        let navHTML = '<ul class="pagination pagination-sm mb-0 gap-1">';

        const prevDisabled = currentPage === 1 ? 'disabled' : '';
        navHTML += `<li class="page-item ${prevDisabled}">
            <button type="button" class="page-item-btn btn btn-sm border" data-page="${currentPage - 1}" ${prevDisabled ? 'disabled' : ''} style="border-radius: 6px; font-weight: 600;">
                <i class="fa-solid fa-chevron-left"></i> Prev
            </button>
        </li>`;

        for (let p = 1; p <= totalPages; p++) {
            const isActive = p === currentPage;
            const btnStyle = isActive 
                ? 'background-color: var(--glr-red); color: #fff; border-color: var(--glr-red); font-weight: 700;' 
                : 'background-color: #fff; color: #334155; border-color: #cbd5e1; font-weight: 600;';
            
            navHTML += `<li class="page-item ${isActive ? 'active' : ''}">
                <button type="button" class="page-item-btn btn btn-sm px-3" data-page="${p}" style="border-radius: 6px; ${btnStyle}">
                    ${p}
                </button>
            </li>`;
        }

        const nextDisabled = currentPage === totalPages ? 'disabled' : '';
        navHTML += `<li class="page-item ${nextDisabled}">
            <button type="button" class="page-item-btn btn btn-sm border" data-page="${currentPage + 1}" ${nextDisabled ? 'disabled' : ''} style="border-radius: 6px; font-weight: 600;">
                Next <i class="fa-solid fa-chevron-right"></i>
            </button>
        </li>`;

        navHTML += '</ul>';
        paginationNav.innerHTML = navHTML;

        paginationNav.querySelectorAll(".page-item-btn").forEach(btn => {
            btn.addEventListener("click", function () {
                const pageNum = parseInt(this.dataset.page);
                if (pageNum && pageNum !== currentPage && pageNum >= 1 && pageNum <= totalPages) {
                    currentPage = pageNum;
                    renderPagination();
                }
            });
        });
    }

    function filterCategories() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';

        filteredRows = tableRows.filter(row => {
            const catName = row.querySelector(".cat-name-text") ? row.querySelector(".cat-name-text").innerText.toLowerCase() : '';
            return !query || catName.includes(query);
        });

        currentPage = 1;
        renderPagination();
    }

    if (searchInput) searchInput.addEventListener("keyup", filterCategories);

    filterCategories();
});
</script>


<?php require_once 'includes/footer.php'; ?>
