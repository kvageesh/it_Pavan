<?php
// Check if user is logged in for all pages except login.php
if (basename($_SERVER['PHP_SELF']) != 'login.php' && !isLoggedIn()) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Asset Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.1);
            padding-left: 30px;
        }
        .sidebar .active {
            background: rgba(255,255,255,0.2);
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-In-Stock { background: #28a745; color: white; }
        .status-Assigned { background: #007bff; color: white; }
        .status-Maintenance { background: #ffc107; color: black; }
        .status-Scrap { background: #dc3545; color: white; }
        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 sidebar">
                <div class="text-center py-4">
                    <h4 class="text-white">IT Asset Manager</h4>
                    <small class="text-white-50">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></small>
                </div>
                <nav>
                    <a href="../index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="../laptops/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'laptops') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-laptop"></i> Laptops
                    </a>
                    <a href="../printers/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'printers') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-printer"></i> Printers
                    </a>
                    <a href="../networks/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'networks') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-hdd-network"></i> Network Devices
                    </a>
                    <a href="../av/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'av') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-tv"></i> AV Systems
                    </a>
                    <!-- Add Desktop link in sidebar navigation -->
                    <a href="../desktops/list.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'desktops') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-pc-display"></i> Desktops
                    </a>
                    <?php if (isAdmin()): ?>
                    <a href="../users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                        <i class="bi bi-people"></i> Users
                    </a>
                    <?php endif; ?>
                    <a href="../logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </nav>
            </div>
            <div class="col-md-10 p-4">
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
    <?php endif; ?>