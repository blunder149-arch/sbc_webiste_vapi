<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Admin Dashboard | Shree Balaji Corporation'; ?>
    </title>

    <!-- Favicon / Browser Tab Logo -->
    <link rel="shortcut icon" href="../images/fav.svg" type="image/svg+xml">
    <link rel="icon" href="../images/fav.svg" type="image/svg+xml">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts (Afacad) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Afacad:ital,wght@0,400..700;1,400..700&display=swap"
        rel="stylesheet">

    <!-- ApexCharts CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.41.0/dist/apexcharts.css">

    <!-- Custom GLR Admin Theme CSS -->
    <style>
        :root {
            --glr-navy-dark: #0B2A59;
            --glr-navy-deep: #06183B;
            --glr-red: #C5161C;
            --glr-light-bg: #f4f6f9;
            --glr-sidebar-width: 260px;
        }

        body {
            font-family: 'Afacad', sans-serif;
            background-color: var(--glr-light-bg);
            color: #1e293b;
            margin: 0;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .glr-sidebar {
            width: var(--glr-sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--glr-navy-dark);
            background-image: linear-gradient(180deg, #0B2A59 0%, #06183B 100%);
            color: #ffffff;
            z-index: 1040;
            transition: all 0.3s ease;
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.12);
            display: flex;
            flex-direction: column;
        }

        .glr-sidebar-brand {
            padding: 24px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glr-sidebar-brand img {
            max-height: 48px;
            width: auto;
        }

        .glr-sidebar-menu {
            padding: 20px 14px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .glr-menu-label {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.45);
            padding: 12px 14px 6px;
        }

        .glr-nav-item {
            list-style: none;
            margin-bottom: 6px;
        }

        .glr-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-size: 18px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .glr-nav-link i {
            font-size: 19px;
            width: 22px;
            text-align: center;
            transition: transform 0.25s ease;
        }

        .glr-nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }

        .glr-nav-link.active {
            background-color: var(--glr-red) !important;
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(197, 22, 28, 0.4);
        }

        .glr-nav-link.active i {
            color: #ffffff !important;
        }

        /* Topbar Styling */
        .glr-topbar {
            margin-left: var(--glr-sidebar-width);
            height: 72px;
            background-color: #ffffff;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1030;
            transition: margin-left 0.3s ease;
        }

        .glr-topbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .sidebar-toggle-btn {
            background: transparent;
            border: none;
            color: #475569;
            font-size: 20px;
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            transition: background 0.2s ease;
        }

        .sidebar-toggle-btn:hover {
            background-color: #f1f5f9;
            color: var(--glr-primary);
        }

        .glr-topbar-search {
            position: relative;
            width: 320px;
        }

        .glr-topbar-search input {
            width: 100%;
            padding: 9px 16px 9px 40px;
            border-radius: 30px;
            border: 1.5px solid #e2e8f0;
            font-size: 16px;
            background-color: #f8fafc;
            outline: none;
            transition: all 0.25s ease;
        }

        .glr-topbar-search input:focus {
            background-color: #ffffff;
            border-color: var(--glr-primary);
            box-shadow: 0 0 0 3px rgba(15, 107, 58, 0.1);
        }

        .glr-topbar-search i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .glr-topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-profile-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #1e293b;
            cursor: pointer;
        }

        .admin-avatar-circle {
            width: 40px;
            height: 40px;
            background-color: var(--glr-navy-dark);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
            border: 2px solid rgba(11, 42, 89, 0.3);
        }

        /* Main Content Wrapper */
        .glr-main-content {
            margin-left: var(--glr-sidebar-width);
            padding: 32px 30px 40px;
            transition: margin-left 0.3s ease;
        }

        /* Cards & Components */
        .glr-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 26px 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            height: 100%;
        }

        .glr-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .glr-card-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--glr-navy-dark);
            margin: 0;
        }

        /* Global Admin Tables Font Size */
        .table th {
            font-size: 16px;
        }
        .table td {
            font-size: 16px;
        }

        /* Welcome Banner Card */
        .welcome-banner-card {
            background: linear-gradient(135deg, #0B2A59 0%, #06183B 100%);
            border-radius: 24px;
            padding: 35px 38px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(11, 42, 89, 0.25);
            margin-bottom: 30px;
        }

        .welcome-banner-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 0);
            background-size: 24px 24px;
            pointer-events: none;
        }

        .welcome-banner-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #ffffff;
        }

        .welcome-banner-subtitle {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.88);
            margin: 0;
            max-width: 680px;
            line-height: 1.6;
        }

        /* Stat Icon Boxes */
        .stat-icon-box {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .stat-icon-box.blue {
            background: #e0f2fe;
            color: #0284c7;
        }

        .stat-icon-box.green {
            background: #e6f4ed;
            color: #0f6b3a;
        }

        .stat-icon-box.amber {
            background: #fef3c7;
            color: #d97706;
        }

        .stat-icon-box.purple {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .stat-number {
            font-size: 30px;
            font-weight: 800;
            color: var(--glr-dark);
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .stat-text-label {
            font-size: 18px;
            font-weight: 800;
            color: black;
        }

        /* Tables & Lists */
        .table-responsive {
            border-radius: 12px;
            overflow-x: auto;
            position: relative;
            -webkit-overflow-scrolling: touch;
        }

        .glr-table {
            width: 100%;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .glr-table th {
            background-color: #f8fafc;
            color: #000000;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 12px 16px;
            border-bottom: 1.5px solid #e2e8f0;
            white-space: nowrap;
            position: sticky;
            top: 0;
            z-index: 5;
        }

        .glr-table td {
            padding: 12px 16px;
            font-size: 13.5px;
            color: #1e293b;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            white-space: nowrap;
        }

        .glr-table td.allow-wrap {
            white-space: normal;
            min-width: 200px;
            max-width: 300px;
        }

        .glr-table tr:hover td {
            background-color: #f8fafc;
        }

        .glr-table tr:last-child td {
            border-bottom: none;
        }

        /* GLR Brand Table & Badge Enhancements */
        .bg-light-primary {
            background-color: #e6f4ed !important;
            color: #0f6b3a !important;
        }

        .bg-light-success {
            background-color: #e6f4ed !important;
            color: #0f6b3a !important;
        }

        .bg-light-info {
            background-color: #e6f4ed !important;
            color: #0f6b3a !important;
        }

        .bg-light-secondary {
            background-color: #f1f5f9 !important;
            color: #64748b !important;
        }

        .btn-light-primary {
            background-color: #e6f4ed;
            color: #0f6b3a;
            border: 1px solid #a7f3d0;
            transition: all 0.2s ease;
        }

        .btn-light-primary:hover {
            background-color: #0f6b3a;
            color: #ffffff;
        }

        .btn-light-info {
            background-color: #e6f4ed;
            color: #0f6b3a;
            border: 1px solid #a7f3d0;
            transition: all 0.2s ease;
        }

        .btn-light-info:hover {
            background-color: #0f6b3a;
            color: #ffffff;
        }

        .btn-light-danger {
            background-color: #fef2f2;
            color: #ef4444;
            border: 1px solid #fecaca;
            transition: all 0.2s ease;
        }

        .btn-light-danger:hover {
            background-color: #ef4444;
            color: #ffffff;
        }

        /* Primary Buttons Theme Override */
        .btn-primary, .btn-glr-primary {
            background-color: var(--glr-red) !important;
            border-color: var(--glr-red) !important;
            color: #ffffff !important;
        }
        .btn-primary:hover, .btn-glr-primary:hover {
            background-color: #a81015 !important;
            border-color: #a81015 !important;
            color: #ffffff !important;
        }

        /* Responsive Mobile Drawer & Mobile Screen Optimizations */
        @media (max-width: 991.98px) {
            .glr-sidebar {
                transform: translateX(-100%);
                width: 280px;
                box-shadow: 10px 0 30px rgba(0, 0, 0, 0.25);
            }

            .glr-sidebar.mobile-show {
                transform: translateX(0);
            }

            .glr-topbar,
            .glr-main-content {
                margin-left: 0 !important;
            }

            .glr-topbar {
                padding: 0 16px;
                height: 64px;
            }

            .glr-main-content {
                padding: 20px 14px 35px;
            }

            .welcome-banner-card {
                padding: 24px 20px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .welcome-banner-title {
                font-size: 22px;
                line-height: 28px;
            }

            .welcome-banner-subtitle {
                font-size: 13.5px;
            }

            .glr-card {
                padding: 20px 16px;
                border-radius: 16px;
            }

            .stat-number {
                font-size: 24px;
            }

            .stat-icon-box {
                width: 44px;
                height: 44px;
                font-size: 18px;
                border-radius: 12px;
            }
        }

        @media (max-width: 575.98px) {
            .glr-topbar {
                padding: 0 12px;
            }
            .glr-main-content {
                padding: 16px 10px 30px;
            }
            .welcome-banner-card {
                padding: 20px 16px;
            }
            .welcome-banner-title {
                font-size: 19px;
                line-height: 25px;
            }
            .glr-card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                margin-bottom: 16px;
            }
            .glr-table th, .glr-table td {
                padding: 10px 12px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>