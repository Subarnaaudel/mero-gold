<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? 'Administrator';

// Handle Delete User
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    $delete_sql = "DELETE FROM users WHERE id = $user_id";
    if ($conn->query($delete_sql)) {
        $success = "User deleted successfully!";
    } else {
        $error = "Error deleting user: " . $conn->error;
    }
}

// Handle Update User
if (isset($_POST['update_user'])) {
    $user_id = intval($_POST['user_id']);
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    
    $update_sql = "UPDATE users SET full_name = '$full_name', phone = '$phone' WHERE id = $user_id";
    if ($conn->query($update_sql)) {
        $success = "User updated successfully!";
    } else {
        $error = "Error updating user: " . $conn->error;
    }
}

// Get total users count
$stats_query = $conn->query("SELECT COUNT(*) as total_users FROM users");
$stats = $stats_query->fetch_assoc();

// Get users list
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT id, full_name, phone, created_at FROM users";

if ($search) {
    $search = $conn->real_escape_string($search);
    $query .= " WHERE full_name LIKE '%$search%' OR phone LIKE '%$search%'";
}

$query .= " ORDER BY created_at DESC";
$users_result = $conn->query($query);

// Get single user for editing
$edit_user = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_query = $conn->query("SELECT id, full_name, phone FROM users WHERE id = $edit_id");
    $edit_user = $edit_query->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Mero Gold</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .search-box {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 300px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        table th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #FFD700;
        }
        table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        .btn-view {
            background-color: #17a2b8;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 3px;
            cursor: pointer;
            margin-right: 5px;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #333;
            border: none;
            padding: 6px 12px;
            border-radius: 3px;
            cursor: pointer;
            margin-right: 5px;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 13px;
        }
        .btn-view:hover { background-color: #138496; }
        .btn-edit:hover { background-color: #e0a800; }
        .btn-delete:hover { background-color: #c82333; }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .modal {
            display: <?php echo isset($edit_user) ? 'block' : 'none'; ?>;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            position: relative;
        }
        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 28px;
            cursor: pointer;
            color: #777;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .btn-submit {
            background-color: #FFD700;
            color: #333;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
        }
        .btn-submit:hover {
            background-color: #e6c200;
        }
        .user-detail-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #17a2b8;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <header class="dashboard-header" style="background-color: #333;">
            <div class="container">
                <div class="logo">
                    <a href="../index.php" style="color: white; text-decoration: none; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-gem" style="color: #FFD700;"></i>
                        <h2 style="margin: 0; color: white;">Mero Gold</h2>
                    </a>
                </div>
                <div>
                    <span style="color: white; margin-right: 20px;">Welcome, <?php echo htmlspecialchars($admin_name); ?>!</span>
                    <button onclick="confirmLogout()" class="login-btn" style="background-color: #dc3545; color: white;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </div>
            </div>
        </header>

        <div class="dashboard-container">
            <nav class="dashboard-sidebar" style="background-color: #333; width: 200px;">
                <h3 style="color: #FFD700; margin-bottom: 30px; text-align: center;">
                    <i class="fas fa-user-shield"></i> Admin
                </h3>
                <ul>
                    <li><a href="dashboard.php" class="active" style="color: white;"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                </ul>
            </nav>

            <main class="dashboard-content" style="padding: 30px;">
                <h2 style="margin-bottom: 30px; color: #333; border-bottom: 2px solid #FFD700; padding-bottom: 10px;">
                    <i class="fas fa-users"></i> Manage Users
                </h2>
                
                <!-- Alert Messages -->
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <!-- Stats Card -->
                <div style="background: white; padding: 25px; border-radius: 8px; margin-bottom: 30px; border-left: 4px solid #FFD700; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 20px;">
                        <i class="fas fa-users" style="font-size: 2.5rem; color: #FFD700;"></i>
                        <div>
                            <h3 style="font-size: 2rem; color: #333; margin: 0;"><?php echo $stats['total_users']; ?></h3>
                            <p style="color: #666; margin: 5px 0 0 0;">Total Registered Users</p>
                        </div>
                    </div>
                    
                </div>

                <!-- Search -->
                <div style="margin-bottom: 25px;">
                    <form method="GET" action="">
                        
                    </form>
                </div>

                <!-- View User Details -->
                <?php if (isset($_GET['view'])): 
                    $view_id = intval($_GET['view']);
                    $view_query = $conn->query("SELECT * FROM users WHERE id = $view_id");
                    $view_user = $view_query->fetch_assoc();
                    if ($view_user):
                ?>
                <div class="user-detail-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h3 style="color: #17a2b8; margin: 0;">
                            <i class="fas fa-user-circle"></i> User Details - #<?php echo str_pad($view_user['id'], 3, '0', STR_PAD_LEFT); ?>
                        </h3>
                        <a href="dashboard.php" style="color: #666; text-decoration: none;">
                            <i class="fas fa-times"></i> Close
                        </a>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                        <div>
                            <p style="color: #666; margin-bottom: 5px;">Full Name</p>
                            <p style="font-size: 1.2rem; font-weight: 600;"><?php echo htmlspecialchars($view_user['full_name']); ?></p>
                        </div>
                        <div>
                            <p style="color: #666; margin-bottom: 5px;">Email Address</p>
                            <p><?php echo htmlspecialchars($view_user['email']); ?></p>
                        </div>
                        <div>
                            <p style="color: #666; margin-bottom: 5px;">Phone Number</p>
                            <p><?php echo htmlspecialchars($view_user['phone'] ?: 'Not provided'); ?></p>
                        </div>
                        <div>
                            <p style="color: #666; margin-bottom: 5px;">Address</p>
                            <p><?php echo htmlspecialchars($view_user['address'] ?: 'Not provided'); ?></p>
                        </div>
                        <div>
                            <p style="color: #666; margin-bottom: 5px;">Join Date</p>
                            <p><?php echo date('F d, Y', strtotime($view_user['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
                <?php 
                    endif;
                endif; 
                ?>

                <!-- Users Table -->
                <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <?php if ($users_result->num_rows > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Phone Number</th>
                                    <th>Join Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($user = $users_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo str_pad($user['id'], 3, '0', STR_PAD_LEFT); ?></td>
                                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['phone'] ?: 'N/A'); ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <a href="?view=<?php echo $user['id']; ?>" class="btn-view">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="?edit=<?php echo $user['id']; ?>" class="btn-edit">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="?delete=<?php echo $user['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div style="text-align: center; padding: 60px;">
                            <i class="fas fa-users" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
                            <h3 style="color: #666; margin-bottom: 10px;">No Users Found</h3>
                            <?php if($search): ?>
                                <p style="color: #999;">No results match your search criteria.</p>
                                <a href="dashboard.php" style="display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #FFD700; color: #333; text-decoration: none; border-radius: 5px;">
                                    View All Users
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Edit User Modal -->
    <?php if ($edit_user): ?>
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="window.location.href='dashboard.php'">&times;</span>
            <h3 style="margin-bottom: 20px; color: #333;">
                <i class="fas fa-edit" style="color: #ffc107;"></i> Edit User
            </h3>
            <form method="POST" action="">
                <input type="hidden" name="user_id" value="<?php echo $edit_user['id']; ?>">
                
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($edit_user['full_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($edit_user['phone']); ?>" placeholder="Enter phone number">
                </div>
                
                <button type="submit" name="update_user" class="btn-submit">
                    <i class="fas fa-save"></i> Update User
                </button>
                
                <a href="dashboard.php" style="display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none;">
                    Cancel
                </a>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Add User Modal -->
    <?php if (isset($_GET['add'])): ?>
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="window.location.href='dashboard.php'">&times;</span>
            <h3 style="margin-bottom: 20px; color: #333;">
                <i class="fas fa-user-plus" style="color: #28a745;"></i> Add New User
            </h3>
            <form method="POST" action="add_user.php">
                <div class="form-group">
                    <label for="new_full_name">Full Name</label>
                    <input type="text" id="new_full_name" name="full_name" required placeholder="Enter full name">
                </div>
                
                <div class="form-group">
                    <label for="new_email">Email Address</label>
                    <input type="email" id="new_email" name="email" required placeholder="Enter email">
                </div>
                
                <div class="form-group">
                    <label for="new_phone">Phone Number</label>
                    <input type="text" id="new_phone" name="phone" placeholder="Enter phone number">
                </div>
                
                <div class="form-group">
                    <label for="new_address">Address</label>
                    <textarea id="new_address" name="address" rows="3" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;" placeholder="Enter address"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="new_password">Password</label>
                    <input type="password" id="new_password" name="password" required minlength="6" placeholder="Enter password (min 6 characters)">
                </div>
                
                <button type="submit" name="add_user" class="btn-submit">
                    <i class="fas fa-user-plus"></i> Create User
                </button>
                
                <a href="dashboard.php" style="display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none;">
                    Cancel
                </a>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script src="../js/script.js"></script>
    <script>
        function confirmLogout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '../logout.php';
            }
        }
    </script>
</body>
</html>