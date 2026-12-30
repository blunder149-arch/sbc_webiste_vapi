<?php
require_once 'auth.php';

// Redirect to dashboard if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard");
    exit;
}

$error_message = "";
$success_message = "";

// Security Query Param Alerts
if (isset($_GET['sec_err'])) {
    if ($_GET['sec_err'] === 'timeout') {
        $error_message = "Session timed out due to 30 minutes of inactivity. Please log in again.";
    } elseif ($_GET['sec_err'] === 'ip_mismatch' || $_GET['sec_err'] === 'ua_mismatch') {
        $error_message = "Security Alert: Session invalidated due to environment change.";
    }
}

// Brute Force Lockout Settings (Max 5 attempts, 15 min lock)
$max_attempts = 5;
$lockout_time = 900; // 15 minutes

if (!isset($_SESSION['failed_attempts'])) {
    $_SESSION['failed_attempts'] = 0;
}

// Check if account is currently locked out
if (isset($_SESSION['lockout_time'])) {
    $time_remaining = $_SESSION['lockout_time'] - time();
    if ($time_remaining > 0) {
        $minutes = ceil($time_remaining / 60);
        $error_message = "🔒 Account Temporarily Locked due to 5 consecutive failed password attempts. Please wait {$minutes} minute(s) before trying again.";
    } else {
        // Lockout expired, reset counter
        unset($_SESSION['failed_attempts']);
        unset($_SESSION['lockout_time']);
    }
}

// Quick Reset for Administrator Testing
if (isset($_GET['reset_lockout'])) {
    unset($_SESSION['failed_attempts']);
    unset($_SESSION['lockout_time']);
    $success_message = "Lockout counter reset successfully.";
}

// Process Login Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_SESSION['lockout_time']) && ($_SESSION['lockout_time'] - time() > 0)) {
        $time_remaining = ceil(($_SESSION['lockout_time'] - time()) / 60);
        $error_message = "🔒 Account Temporarily Locked due to 5 failed login attempts. Try again in {$time_remaining} minute(s).";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $creds = get_admin_credentials($username);
        $valid_username = $creds['username'] ?? 'Admin';

        if (strtolower($username) === strtolower($valid_username) && verify_admin_password($password, $username)) {
            
            // Reset failed attempts on successful login
            unset($_SESSION['failed_attempts']);
            unset($_SESSION['lockout_time']);

            // Regenerate Session ID to Prevent Session Fixation
            session_regenerate_id(true);

            // Set Session Security Parameters
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $valid_username;
            $_SESSION['admin_ip'] = $_SERVER['REMOTE_ADDR'] ?? '';
            $_SESSION['admin_ua'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $_SESSION['last_activity'] = time();

            header("Location: dashboard");
            exit;
        } else {
            // Increment failed attempt counter
            $_SESSION['failed_attempts'] = ($_SESSION['failed_attempts'] ?? 0) + 1;
            $remaining = $max_attempts - $_SESSION['failed_attempts'];

            if ($_SESSION['failed_attempts'] >= $max_attempts) {
                $_SESSION['lockout_time'] = time() + $lockout_time;
                $error_message = "🔒 Security Lockout: You have entered wrong credentials 5 times. Admin portal is locked for 15 minutes.";
            } else {
                $error_message = "Invalid username or password. Remaining attempts: {$remaining} of {$max_attempts}.";
            }
        }
    }
}

// Generate CSRF Token Safeguard
if (!function_exists('generate_csrf_token')) {
    function generate_csrf_token() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Shree Balaji Corporation</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Favicon / Browser Tab Logo -->
    <link rel="shortcut icon" href="../images/fav.svg" type="image/svg+xml">
    <link rel="icon" href="../images/fav.svg" type="image/svg+xml">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts (Afacad) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Afacad:ital,wght@0,400..700;1,400..700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --glr-dark: #0B2A59;
            --glr-theme: #06183B;
            --glr-primary: #C5161C;
            --glr-red: #C5161C;
            --glr-light-bg: #f4f6f9;
        }

        body {
            font-family: 'Afacad', sans-serif;
            background: linear-gradient(180deg, #0B2A59 0%, #06183B 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 25px 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Geometric Subtle Grid Overlay */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 0);
            background-size: 28px 28px;
            pointer-events: none;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            border-radius: 24px;
            padding: 45px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
            position: relative;
            z-index: 2;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Z+ Security Badge Top Pill */
        .security-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e6f4ed;
            color: var(--glr-primary);
            font-size: 11.5px;
            font-weight: 800;
            padding: 5px 14px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 20px;
            border: 1px solid rgba(15, 107, 58, 0.2);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 24px;
        }

        .login-logo img {
            max-height: 48px;
            width: auto;
        }

        .login-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-header h2 {
            color: var(--glr-dark);
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .login-header p {
            color: #64748b;
            font-size: 17px;
            margin: 0;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            font-size: 17px;
            color: #334155;
            margin-bottom: 8px;
            display: block;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
            transition: color 0.25s ease;
        }

        .input-group-custom .form-control {
            padding: 13px 16px 13px 44px;
            font-size: 14.5px;
            border-radius: 12px;
            border: 1.5px solid #cbd5e1;
            background-color: #f8fafc;
            color: #0f172a;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .input-group-custom .form-control:focus {
            background-color: #ffffff;
            border-color: var(--glr-primary);
            box-shadow: 0 0 0 4px rgba(15, 107, 58, 0.12);
            outline: none;
        }

        .input-group-custom .form-control:focus+.input-icon,
        .input-group-custom:focus-within .input-icon {
            color: var(--glr-primary);
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            font-size: 15px;
            transition: color 0.25s ease;
        }

        .password-toggle:hover {
            color: #334155;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            font-size: 13px;
        }

        .form-check-input:checked {
            background-color: var(--glr-primary);
            border-color: var(--glr-primary);
        }

        .forgot-link {
            color: var(--glr-primary);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.25s ease;
        }

        .forgot-link:hover {
            color: var(--glr-dark);
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #C5161C 0%, #a81015 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 16px;
            padding: 14px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            /* box-shadow: 0 8px 20px rgba(197, 22, 28, 0.35); */
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(197, 22, 28, 0.45);
            background: linear-gradient(135deg, #d91d24 0%, #C5161C 100%);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            margin-top: 26px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 500;
        }

        .alert-danger-custom {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 22px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.45;
        }

        .security-footer-badges {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
        }

        .security-footer-badges span {
            display: flex;
            align-items: center;
            gap: 4px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <!-- Header Logo & Z+ Security Badge -->
        <!-- <div class="text-center">
            <span class="security-badge-pill">
                <i class="fa-solid fa-shield-halved"></i> Z+ Enterprise Security
            </span>
        </div> -->

        <div class="login-logo">
            <a href="../index.php">
                <img src="../images/logo.svg" alt="Shree Balaji Corporation" style="max-height: 65px; max-width: 100%; width: auto;">
            </a>
        </div>

        <div class="login-header">
            <h2>Admin Portal</h2>
            <p>Enter your credentials to access the management dashboard</p>
        </div>

        <!-- Error Notification -->
        <?php if (!empty($error_message)): ?>
            <div class="alert-danger-custom">
                <i class="fa-solid fa-triangle-exclamation" style="margin-top: 2px; flex-shrink: 0;"></i>
                <span><?php echo htmlspecialchars($error_message); ?></span>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="login" method="POST" autocomplete="off">

            <!-- Hidden CSRF Security Token -->
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

            <!-- Username Input -->
            <div class="form-group">
                <label class="form-label" for="username">Username or Email</label>
                <div class="input-group-custom">
                    <i class="fa-solid fa-user input-icon"></i>
                    <input type="text" id="username" name="username" class="form-control"
                        placeholder="Enter admin username" required autofocus>
                </div>
            </div>

            <!-- Password Input -->
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-group-custom">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Enter password" required>
                    <i class="fa-solid fa-eye password-toggle" id="togglePassword"></i>
                </div>
            </div>

            <!-- Options Row -->
            <!-- <div class="form-options">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label text-secondary" for="remember">Remember me</label>
                </div>
                <a href="javascript:void(0);"
                    onclick="alert('Contact SBC System Administrator for secure password reset.');"
                    class="forgot-link">Forgot password?</a>
            </div> -->

            <!-- Submit Button -->
            <button type="submit" class="btn-login">
                <i class="fa-solid fa-lock"></i>
                <span>Sign In to Dashboard</span>
            </button>

        </form>

        <!-- Security Badges Footer -->
        <div class="login-footer">
            <div>&copy; <?php echo date('Y'); ?> Shree Balaji Corporation. All rights reserved.</div>
            <!-- <div class="security-footer-badges">
                <span><i class="fa-solid fa-key" style="color: #0f6b3a;"></i> Bcrypt Encrypted</span>
                <span>•</span>
                <span><i class="fa-solid fa-shield-cat" style="color: #0f6b3a;"></i> CSRF & Rate-Limit Protected</span>
            </div> -->
        </div>

    </div>

    <!-- Toggle Password Visibility JS -->
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
    <script src="../js/protect.js"></script>

</body>

</html>