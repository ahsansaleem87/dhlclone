<?php
session_start();
require_once '../config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../login.php");
    exit();
}

$message = '';

// Handle user status toggle
if (isset($_POST['toggle_status'])) {
    $user_id = $_POST['user_id'];
    $new_status = $_POST['new_status'];
    
    $stmt = $pdo->prepare("UPDATE users SET is_active = ? WHERE id = ? AND is_admin = FALSE");
    if ($stmt->execute([$new_status, $user_id])) {
        $message = "User status updated successfully.";
    } else {
        $message = "Error updating user status.";
    }
}

// Get all users (excluding admin)
$stmt = $pdo->query("SELECT * FROM users WHERE is_admin = FALSE ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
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

        .message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border: 1px solid #c3e6cb;
        }

        .users-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .table-header {
            background: #1e3a8a;
            color: white;
            padding: 1rem;
            font-weight: bold;
        }

        .user-row {
            display: grid;
            grid-template-columns: 2fr 2fr 1fr 1fr 1fr 1fr;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #eee;
            align-items: center;
        }

        .user-row:last-child {
            border-bottom: none;
        }

        .user-row:nth-child(even) {
            background: #f8f9fa;
        }

        .user-name {
            font-weight: bold;
            color: #333;
        }

        .user-email {
            color: #666;
            font-size: 0.9rem;
        }

        .user-type {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
        }

        .type-personal {
            background: #e3f2fd;
            color: #1565c0;
        }

        .type-business {
            background: #f3e5f5;
            color: #7b1fa2;
        }

        .type-enterprise {
            background: #e8f5e8;
            color: #2e7d32;
        }

        .type-government {
            background: #fff3e0;
            color: #ef6c00;
        }

        .user-status {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .toggle-btn {
            background: #1e3a8a;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: background 0.3s ease;
        }

        .toggle-btn:hover {
            background: #1e40af;
        }

        .back-btn {
            background: #6c757d;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.3s ease;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .back-btn:hover {
            background: #5a6268;
        }

        @media (max-width: 768px) {
            .user-row {
                grid-template-columns: 1fr;
                gap: 0.5rem;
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
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        
        <h1 class="page-title">Manage Users</h1>
        
        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="users-table">
            <div class="table-header">
                <div class="user-row">
                    <div>User Information</div>
                    <div>Contact</div>
                    <div>Account Type</div>
                    <div>Status</div>
                    <div>Joined</div>
                    <div>Actions</div>
                </div>
            </div>
            
            <?php foreach ($users as $user): ?>
                <div class="user-row">
                    <div>
                        <div class="user-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
                        <div class="user-email">@<?php echo htmlspecialchars($user['username']); ?></div>
                    </div>
                    <div>
                        <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                        <?php if ($user['phone']): ?>
                            <div class="user-email"><?php echo htmlspecialchars($user['phone']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="user-type type-<?php echo $user['account_type']; ?>">
                            <?php echo ucfirst($user['account_type']); ?>
                        </div>
                    </div>
                    <div>
                        <div class="user-status <?php echo $user['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                        </div>
                    </div>
                    <div>
                        <div class="user-email"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></div>
                    </div>
                    <div>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <input type="hidden" name="new_status" value="<?php echo $user['is_active'] ? '0' : '1'; ?>">
                            <button type="submit" name="toggle_status" class="toggle-btn">
                                <?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
