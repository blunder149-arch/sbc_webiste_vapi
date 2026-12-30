<?php
require_once 'auth.php';
check_admin_auth();

$page_title = "Admin Settings | Shree Balaji Corporation Admin";

$success_message = "";
$error_message = "";

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $current_user = $_SESSION['admin_username'] ?? null;

    // Change Admin Password
    if ($action === 'change_password') {
        $current_password = trim($_POST['current_password'] ?? '');
        $new_password = trim($_POST['new_password'] ?? '');
        $confirm_password = trim($_POST['confirm_password'] ?? '');

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error_message = "All password fields are required.";
        } elseif (!verify_admin_password($current_password, $current_user)) {
            $error_message = "The Current Password you entered is incorrect.";
        } elseif ($new_password !== $confirm_password) {
            $error_message = "New Password and Confirm Password do not match.";
        } elseif (strlen($new_password) < 4) {
            $error_message = "New password must be at least 4 characters long.";
        } else {
            update_admin_password($new_password);
            $success_message = "Admin password updated successfully! Please use your new password for future logins.";
        }
    }
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
require_once 'includes/topbar.php';
?>

<main class="glr-main-content d-flex flex-column justify-content-center align-items-center"
    style="min-height: calc(100vh - 90px);">

    <div class="w-100" style="max-width: 540px;">
        <!-- Alert Notifications -->
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show fw-bold mb-4" role="alert"
                style="border-radius: 12px; background-color: #e6f4ed; color: #0f6b3a; border: 1px solid #a7f3d0;">
                <i class="fa-solid fa-circle-check me-2"></i> <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show fw-bold mb-4" role="alert"
                style="border-radius: 12px;">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Change Admin Password -->
        <div class="glr-card" style="border-radius: 16px;">
            <div class="glr-card-header pb-3 mb-3 border-bottom justify-content-center">
                <h5 class="fw-extrabold mb-0" style="color: var(--glr-dark);"><i
                        class="fa-solid fa-key me-2 text-danger"></i> Change Admin Password</h5>
            </div>

            <form action="settings" method="POST">
                <input type="hidden" name="action" value="change_password">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Password *</label>
                    <input type="password" name="current_password" class="form-control py-2"
                        placeholder="Enter current password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">New Password *</label>
                    <input type="password" name="new_password" class="form-control py-2"
                        placeholder="Enter new password" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Confirm New Password *</label>
                    <input type="password" name="confirm_password" class="form-control py-2"
                        placeholder="Re-enter new password" required>
                </div>
                <button type="submit" class="btn btn-primary fw-bold px-4 py-2 w-100"
                    style="border-radius: 10px; background-color: var(--glr-red); border: none;">
                    <i class="fa-solid fa-lock me-1"></i> Update Password
                </button>
            </form>
        </div>
    </div>

</main>


<?php require_once 'includes/footer.php'; ?>