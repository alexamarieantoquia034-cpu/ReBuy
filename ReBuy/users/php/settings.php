<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - ReBuy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/sidebar.css">
    <link rel="stylesheet" href="../css/settings.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <i class="fas fa-shopping-bag"></i>
                <span>ReBuy</span>
            </div>
            <nav class="nav-menu">
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="notification.php" class="nav-item">
                    <i class="fas fa-bell"></i>
                    <span>Notification</span>
                </a>
                <a href="message.php" class="nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>Message</span>
                </a>
                <a href="wishlist.php" class="nav-item">
                    <i class="fas fa-heart"></i>
                    <span>Wishlist</span>
                </a>
                <a href="orders.php" class="nav-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
            </nav>
            <div class="sidebar-bottom">
                <a href="settings.php" class="nav-item active">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="top-header">
                <h2>Settings</h2>
            </header>

            <!-- Content Section -->
            <section class="content-section">
                <div class="settings-form">
                    <h3><i class="fas fa-user-circle"></i> Account Settings</h3>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" value="<?php echo $user['username']; ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo $user['email'] ?? ''; ?>" placeholder="Enter your email">
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" placeholder="Enter your phone number">
                        </div>

                        <div class="form-group-row">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="firstname" placeholder="Enter first name">
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="lastname" placeholder="Enter last name">
                            </div>
                        </div>

                        <div class="btn-group">
                            <button type="submit" class="btn-primary">Save Changes</button>
                            <button type="reset" class="btn-secondary">Reset</button>
                        </div>
                    </form>
                </div>

                <!-- Security Section -->
                <div class="settings-form" style="margin-top: 40px;">
                    <h3><i class="fas fa-lock"></i> Security Settings</h3>

                    <div class="settings-section">
                        <h4>Change Password</h4>
                        <form method="POST" action="">
                            <div class="form-group">
                                <label>Current Password</label>
                                <input type="password" name="current_password" placeholder="Enter current password">
                            </div>

                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" name="new_password" placeholder="Enter new password">
                            </div>

                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" name="confirm_password" placeholder="Confirm new password">
                            </div>

                            <div class="btn-group">
                                <button type="submit" class="btn-primary">Update Password</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Preferences Section -->
                <div class="settings-form" style="margin-top: 40px;">
                    <h3><i class="fas fa-bell"></i> Notification Preferences</h3>

                    <div class="settings-section">
                        <div class="setting-item">
                            <div class="setting-item-info">
                                <h5>Email Notifications</h5>
                                <p>Receive notifications via email</p>
                            </div>
                            <div class="toggle-switch active"></div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-item-info">
                                <h5>Order Updates</h5>
                                <p>Get updates about your orders</p>
                            </div>
                            <div class="toggle-switch active"></div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-item-info">
                                <h5>Special Offers</h5>
                                <p>Receive promotions and special deals</p>
                            </div>
                            <div class="toggle-switch"></div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>