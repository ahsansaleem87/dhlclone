<?php
session_start();
require_once '../config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../login.php");
    exit();
}

// Get statistics
$stats = [];

// Total users
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE is_admin = FALSE");
$stats['total_users'] = $stmt->fetch()['total'];

// Active users
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE is_admin = FALSE AND is_active = TRUE");
$stats['active_users'] = $stmt->fetch()['total'];

// Total shipments
$stmt = $pdo->query("SELECT COUNT(*) as total FROM shipments");
$stats['total_shipments'] = $stmt->fetch()['total'];

// Recent users (last 10)
$stmt = $pdo->query("SELECT * FROM users WHERE is_admin = FALSE ORDER BY created_at DESC LIMIT 10");
$recent_users = $stmt->fetchAll();

// Recent shipments (last 10)
$stmt = $pdo->query("SELECT s.*, u.username FROM shipments s LEFT JOIN users u ON s.user_id = u.id ORDER BY s.created_at DESC LIMIT 10");
$recent_shipments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DHL Express</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1f2937 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .admin-nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .admin-nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s ease;
        }

        .admin-nav a:hover {
            opacity: 0.8;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-title {
            color: #1e3a8a;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 1.1rem;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .content-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .content-card h3 {
            color: #1e3a8a;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }

        .user-item, .shipment-item {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-item:last-child, .shipment-item:last-child {
            border-bottom: none;
        }

        .user-info, .shipment-info {
            flex: 1;
        }

        .user-name, .shipment-number {
            font-weight: bold;
            color: #333;
        }

        .user-email, .shipment-details {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .user-status {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .view-all-btn {
            background: #1e3a8a;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.3s ease;
        }

        .view-all-btn:hover {
            background: #1e40af;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <a href="dashboard.php" class="logo">DHL Admin</a>
            <div class="admin-nav">
                <a href="users.php">Manage Users</a>
                <a href="shipments.php">View Shipments</a>
                <a href="reports.php">Reports</a>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <h1 class="page-title">Admin Dashboard</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['active_users']; ?></div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_shipments']; ?></div>
                <div class="stat-label">Total Shipments</div>
            </div>
        </div>

        <div class="content-grid">
            <div class="content-card">
                <h3>Recent Users</h3>
                <?php foreach ($recent_users as $user): ?>
                    <div class="user-item">
                        <div class="user-info">
                            <div class="user-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
                            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                        </div>
                        <div class="user-status <?php echo $user['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div style="margin-top: 1rem;">
                    <a href="users.php" class="view-all-btn">View All Users</a>
                </div>
            </div>

            <div class="content-card">
                <h3>Recent Shipments</h3>
                <?php foreach ($recent_shipments as $shipment): ?>
                    <div class="shipment-item">
                        <div class="shipment-info">
                            <div class="shipment-number"><?php echo htmlspecialchars($shipment['tracking_number']); ?></div>
                            <div class="shipment-details">
                                <?php echo htmlspecialchars($shipment['sender_name']); ?> → <?php echo htmlspecialchars($shipment['recipient_name']); ?>
                                <br>
                                <small>By: <?php echo htmlspecialchars($shipment['username'] ?? 'Guest'); ?></small>
                            </div>
                        </div>
                        <div class="user-status status-active">
                            <?php echo ucfirst(str_replace('_', ' ', $shipment['status'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div style="margin-top: 1rem;">
                    <a href="shipments.php" class="view-all-btn">View All Shipments</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
