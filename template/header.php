<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = $page_title ?? 'Inventaris Sederhana';
$activePage = $activePage ?? '';
$rootPath = $rootPath ?? '.';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc($page_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-bg: #f8f9fa;
            --sidebar-border: #e9ecef;
            --main-bg: #ffffff;
            --text-dark: #212529;
            --text-muted: #6c757d;
        }
        body {
            background: #f1f3f5;
            color: var(--text-dark);
        }
        .sidebar {
            width: 230px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            padding: 1.25rem 0;
        }
        .sidebar .nav-link {
            color: var(--text-muted);
            padding: 0.75rem 1.5rem;
        }
        .sidebar .nav-link.active {
            background: #ffffff;
            color: var(--text-dark);
            font-weight: 600;
        }
        .content {
            margin-left: 230px;
            padding: 1.75rem;
            min-height: 100vh;
            background: var(--main-bg);
        }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid var(--sidebar-border);
            padding: 1rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .card-simple {
            border: 1px solid var(--sidebar-border);
            border-radius: 0.75rem;
        }
        .form-note {
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        .btn-white {
            background: #ffffff;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="px-4 mb-4">
        <h5 class="mb-1">Inventaris</h5>
        <small class="text-muted">Sistem sederhana</small>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link <?php echo $activePage === 'dashboard' ? 'active' : ''; ?>" href="<?php echo $rootPath; ?>/dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a class="nav-link <?php echo $activePage === 'barang' ? 'active' : ''; ?>" href="<?php echo $rootPath; ?>/barang/tampil.php"><i class="bi bi-box-seam me-2"></i>Data Barang</a>
        <a class="nav-link <?php echo $activePage === 'transaksi' ? 'active' : ''; ?>" href="<?php echo $rootPath; ?>/transaksi/tampil.php"><i class="bi bi-receipt me-2"></i>Transaksi</a>
        <a class="nav-link text-danger" href="<?php echo $rootPath; ?>/auth/logout.php" onclick="return confirmLogout();"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
    </nav>
</div>
<div class="content">
    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0"><?php echo esc($page_title); ?></h4>
        </div>
        <div class="text-end">
            <div class="small text-muted">User: <?php echo esc($_SESSION['user'] ?? 'Guest'); ?></div>
        </div>
    </div>
