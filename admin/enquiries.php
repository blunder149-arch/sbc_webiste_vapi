<?php
require_once 'auth.php';
check_admin_auth();
require_once __DIR__ . '/includes/db.php';

$page_title = "Enquiries Management | Shree Balaji Corporation Admin";
$conn = get_db_connection();

function sync_enquiries_json($conn)
{
    $res = $conn->query("SELECT * FROM enquiries ORDER BY id DESC");
    $enqs = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $enqs[] = [
                'id' => 'ENQ-' . sprintf("%04d", $r['id']),
                'raw_id' => intval($r['id']),
                'name' => $r['name'],
                'company' => $r['company'],
                'email' => $r['email'],
                'phone' => $r['phone'],
                'product' => $r['product'],
                'message' => $r['message'],
                'date' => date('Y-m-d H:i', strtotime($r['created_at'])),
                'status' => $r['status']
            ];
        }
    }
    @file_put_contents(__DIR__ . '/data/enquiries.json', json_encode($enqs, JSON_PRETTY_PRINT));
}

$success_message = "";
$error_message = "";

// Handle Actions (Update Status, Delete via MySQL DB)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_status') {
        $id = intval($_POST['id'] ?? 0);
        $new_status = $_POST['status'] ?? 'New';

        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE enquiries SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $new_status, $id);
            if ($stmt->execute()) {
                sync_enquiries_json($conn);
                header("Location: enquiries?msg=updated");
                exit;
            }
        }
    }

    if ($action === 'delete_enquiry') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM enquiries WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                sync_enquiries_json($conn);
                header("Location: enquiries?msg=deleted");
                exit;
            }
        }
    }
}

// Load enquiries from MySQL DB
$enquiries = [];
$res = $conn->query("SELECT * FROM enquiries ORDER BY id DESC");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $enquiries[] = [
            'id' => 'ENQ-' . sprintf("%04d", $r['id']),
            'raw_id' => intval($r['id']),
            'name' => $r['name'],
            'company' => $r['company'],
            'email' => $r['email'],
            'phone' => $r['phone'],
            'product' => $r['product'],
            'message' => $r['message'],
            'date' => date('Y-m-d H:i', strtotime($r['created_at'])),
            'status' => $r['status']
        ];
    }
}

// Notification Message
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'updated')
        $success_message = "Enquiry status updated successfully!";
    if ($_GET['msg'] === 'deleted')
        $success_message = "Enquiry record deleted successfully!";
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';
?>

<main class="glr-main-content">

    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-extrabold mb-1" style="font-size: 24px; color: var(--glr-dark);">Enquiries Management</h1>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show fw-bold mb-4" role="alert" style="border-radius: 12px;">
            <i class="fa-solid fa-circle-check me-2"></i> <?php echo htmlspecialchars($success_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show fw-bold mb-4" role="alert" style="border-radius: 12px;">
            <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo htmlspecialchars($error_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Simple, Neat & Clean Table Card -->
    <div class="glr-card" style="border-radius: 16px;">

        <!-- Table Search & Status Filter Bar -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
            <!-- Left: Search Box -->
            <div class="position-relative" style="min-width: 280px; max-width: 340px;">
                <i class="fa-solid fa-magnifying-glass position-absolute text-muted"
                    style="left: 14px; top: 50%; transform: translateY(-50%); font-size: 14px;"></i>
                <input type="text" id="searchEnquiryInput" class="form-control ps-5 py-2"
                    placeholder="Search enquiry by name, company..."
                    style="border-radius: 10px; border: 1.5px solid #e2e8f0; font-size: 16px;">
            </div>

            <!-- Right: Status Filter Dropdown -->
            <div class="d-flex align-items-center gap-2">
                <label for="statusFilterSelect" class="form-label mb-0 fw-semibold text-muted"
                    style="font-size: 16px; white-space: nowrap;">
                    <i class="fa-solid fa-filter text-danger me-1"></i> Status:
                </label>
                <select id="statusFilterSelect" class="form-select py-2 fw-semibold"
                    style="border-radius: 10px; border: 1.5px solid #e2e8f0; font-size: 16px; min-width: 170px; color: var(--glr-dark);">
                    <option value="ALL">All Statuses</option>
                    <option value="New">New</option>
                    <option value="In Contact">In Contact</option>
                    <option value="Resolved">Resolved</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="glr-table" id="enquiriesTable">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 110px; font-size: 16px;">#ID</th>
                        <th style="font-size: 16px;">Customer Name</th>
                        <th style="font-size: 16px;">Contact Details</th>
                        <th style="width: 220px; font-size: 16px;">Product Interest</th>
                        <th class="text-center" style="width: 130px; font-size: 16px;">Status</th>
                        <th class="text-center" style="width: 140px; font-size: 16px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($enquiries)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted" style="font-size: 16px;">No customer enquiries found. New submissions
                                from the website will appear here automatically.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($enquiries as $enq): ?>
                            <tr class="enquiry-row">
                                <td class="text-center fw-bold text-muted" style="font-size: 16px;">
                                    <?php echo htmlspecialchars($enq['id']); ?><br>
                                    <span
                                        style="font-size: 13px; font-weight: 500; color: #94a3b8;"><?php echo htmlspecialchars($enq['date'] ?? ''); ?></span>
                                </td>
                                <td>
                                    <h6 class="fw-bold mb-0 enq-name-text" style="color: var(--glr-dark); font-size: 16px;">
                                        <?php echo htmlspecialchars($enq['name']); ?></h6>
                                    <span class="text-muted"
                                        style="font-size: 14px;"><?php echo htmlspecialchars($enq['company'] ?? ''); ?></span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column" style="font-size: 15px;">
                                        <a href="mailto:<?php echo htmlspecialchars($enq['email']); ?>"
                                            class="text-decoration-none text-dark fw-semibold"><i
                                                class="fa-solid fa-envelope me-1 text-danger"></i>
                                            <?php echo htmlspecialchars($enq['email']); ?></a>
                                        <a href="tel:<?php echo htmlspecialchars($enq['phone']); ?>"
                                            class="text-decoration-none text-muted"><i
                                                class="fa-solid fa-phone me-1 text-danger"></i>
                                            <?php echo htmlspecialchars($enq['phone']); ?></a>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold enq-prod-text"
                                        style="color: #334155; font-size: 16px;"><?php echo htmlspecialchars($enq['product']); ?></span>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status = $enq['status'] ?? 'New';
                                    $badge_class = 'bg-success';
                                    if ($status === 'In Contact')
                                        $badge_class = 'bg-warning text-dark';
                                    if ($status === 'Resolved')
                                        $badge_class = 'bg-secondary';
                                    ?>
                                    <span class="badge <?php echo $badge_class; ?> px-3 py-2 fw-bold enq-status-badge"
                                        style="font-size: 16px;">
                                        <?php echo htmlspecialchars($status); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-2 justify-content-center">
                                        <!-- View Message Button -->
                                        <button type="button" class="btn btn-sm btn-light border text-info btn-view-enquiry"
                                            title="View Message" data-bs-toggle="modal" data-bs-target="#viewEnquiryModal"
                                            data-id="<?php echo htmlspecialchars($enq['id']); ?>"
                                            data-name="<?php echo htmlspecialchars($enq['name']); ?>"
                                            data-company="<?php echo htmlspecialchars($enq['company']); ?>"
                                            data-email="<?php echo htmlspecialchars($enq['email']); ?>"
                                            data-phone="<?php echo htmlspecialchars($enq['phone']); ?>"
                                            data-product="<?php echo htmlspecialchars($enq['product']); ?>"
                                            data-date="<?php echo htmlspecialchars($enq['date']); ?>"
                                            data-status="<?php echo htmlspecialchars($enq['status']); ?>"
                                            data-message="<?php echo htmlspecialchars($enq['message']); ?>">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <!-- Edit Status Button -->
                                        <button type="button" class="btn btn-sm btn-light border text-primary btn-edit-status"
                                            title="Change Status" data-rawid="<?php echo htmlspecialchars($enq['raw_id']); ?>"
                                            data-status="<?php echo htmlspecialchars($enq['status']); ?>">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>

                                        <!-- Delete Form -->
                                        <form action="enquiries" method="POST" class="d-inline mb-0"
                                            onsubmit="return confirm('Are you sure you want to delete this enquiry?');">
                                            <input type="hidden" name="action" value="delete_enquiry">
                                            <input type="hidden" name="id"
                                                value="<?php echo htmlspecialchars($enq['raw_id']); ?>">
                                            <button type="submit" class="btn btn-sm btn-light border text-danger"
                                                title="Delete Enquiry">
                                                <i class="fa-solid fa-trash"></i>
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
    </div>

</main>

<!-- Modal: View Enquiry Message -->
<div class="modal fade" id="viewEnquiryModal" tabindex="-1" aria-labelledby="viewEnquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 18px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.2);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-extrabold" id="view_enq_title" style="color: var(--glr-dark);">Enquiry Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <div class="list-group list-group-flush border rounded-3 mb-3">
                    <div class="list-group-item d-flex justify-content-between"><strong>Customer Name:</strong> <span
                            id="view_enq_name" class="fw-semibold text-dark"></span></div>
                    <div class="list-group-item d-flex justify-content-between"><strong>Company:</strong> <span
                            id="view_enq_company" class="fw-semibold text-dark"></span></div>
                    <div class="list-group-item d-flex justify-content-between"><strong>Email:</strong> <span
                            id="view_enq_email" class="fw-semibold text-dark"></span></div>
                    <div class="list-group-item d-flex justify-content-between"><strong>Phone:</strong> <span
                            id="view_enq_phone" class="fw-semibold text-dark"></span></div>
                    <div class="list-group-item d-flex justify-content-between"><strong>Product Interest:</strong> <span
                            id="view_enq_product" class="fw-semibold text-danger"></span></div>
                    <div class="list-group-item d-flex justify-content-between"><strong>Date Submitted:</strong> <span
                            id="view_enq_date" class="fw-semibold text-muted"></span></div>
                </div>
                <div class="p-3 bg-light rounded-3 border">
                    <h6 class="fw-bold mb-2 text-dark"><i class="fa-solid fa-comment-dots me-1 text-danger"></i>
                        Customer Requirements / Message:</h6>
                    <p id="view_enq_message" class="mb-0 text-muted"
                        style="white-space: pre-line; line-height: 1.5; font-size: 14px;"></p>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Change Status -->
<div class="modal fade" id="editStatusModal" tabindex="-1" aria-labelledby="editStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius: 18px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.2);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-extrabold" style="color: var(--glr-dark);">Update Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="enquiries" method="POST">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="id" id="edit_status_id">
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Status</label>
                        <select name="status" id="edit_status_select" class="form-select py-2 fw-semibold">
                            <option value="New">New</option>
                            <option value="In Contact">In Contact</option>
                            <option value="Resolved">Resolved</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light fw-bold border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4"
                        style="background-color: var(--glr-red); border: none;">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // View Enquiry JS
        const viewBtns = document.querySelectorAll(".btn-view-enquiry");
        viewBtns.forEach(btn => {
            btn.addEventListener("click", function () {
                document.getElementById('view_enq_title').innerText = "Enquiry " + this.dataset.id;
                document.getElementById('view_enq_name').innerText = this.dataset.name;
                document.getElementById('view_enq_company').innerText = this.dataset.company;
                document.getElementById('view_enq_email').innerText = this.dataset.email;
                document.getElementById('view_enq_phone').innerText = this.dataset.phone;
                document.getElementById('view_enq_product').innerText = this.dataset.product;
                document.getElementById('view_enq_date').innerText = this.dataset.date;
                document.getElementById('view_enq_message').innerText = this.dataset.message;
            });
        });

        // Edit Status JS
        const statusBtns = document.querySelectorAll(".btn-edit-status");
        const statusModal = new bootstrap.Modal(document.getElementById('editStatusModal'));
        statusBtns.forEach(btn => {
            btn.addEventListener("click", function () {
                document.getElementById('edit_status_id').value = this.dataset.rawid;
                document.getElementById('edit_status_select').value = this.dataset.status;
                statusModal.show();
            });
        });

        // Live Search & Status Filter JS
        const searchInput = document.getElementById("searchEnquiryInput");
        const statusSelect = document.getElementById("statusFilterSelect");

        function filterEnquiries() {
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const selectedStatus = statusSelect ? statusSelect.value.toLowerCase().trim() : 'all';

            const rows = document.querySelectorAll(".enquiry-row");
            rows.forEach(row => {
                const textContent = row.innerText.toLowerCase();
                const statusBadge = row.querySelector(".enq-status-badge") ? row.querySelector(".enq-status-badge").innerText.toLowerCase() : '';

                const matchesQuery = !query || textContent.includes(query);
                const matchesStatus = (selectedStatus === 'all' || selectedStatus === 'all statuses') || (statusBadge === selectedStatus);

                row.style.display = (matchesQuery && matchesStatus) ? "" : "none";
            });
        }

        if (searchInput) searchInput.addEventListener("keyup", filterEnquiries);
        if (statusSelect) statusSelect.addEventListener("change", filterEnquiries);
    });
</script>


<?php require_once 'includes/footer.php'; ?>