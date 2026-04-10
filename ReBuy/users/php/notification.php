<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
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
    <title>Notifications - ReBuy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/sidebar.css">
    <link rel="stylesheet" href="../css/notification.css">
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
                <a href="notification.php" class="nav-item active">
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
                <a href="settings.php" class="nav-item">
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
                <div class="search-bar">
                    <input type="text" placeholder="Search notifications...">
                    <button><i class="fas fa-search"></i></button>
                </div>
                <div class="header-right">
                    <a href="cart.php" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="badge">0</span>
                    </a>
                    <div class="user-profile">
                        <img src="https://via.placeholder.com/40" alt="Profile">
                        <span class="username"><?php echo $user['username']; ?></span>
                    </div>
                </div>
            </header>

            <!-- Content Section -->
            <section class="content-section">
                <h2>Notifications</h2>
                <div class="notification-list">
                    <div class="notification-item">
                        <i class="fas fa-box"></i>
                        <div class="notification-content">
                            <h4>Order Shipped</h4>
                            <p>Your order #12345 has been shipped!</p>
                            <span class="notification-time">2 hours ago</span>
                        </div>
                    </div>
                    <div class="notification-item">
                        <i class="fas fa-tag"></i>
                        <div class="notification-content">
                            <h4>Special Offer</h4>
                            <p>Get 30% off on your next purchase!</p>
                            <span class="notification-time">1 day ago</span>
                        </div>
                    </div>
                    <div class="notification-item">
                        <i class="fas fa-heart"></i>
                        <div class="notification-content">
                            <h4>Wishlist Price Drop</h4>
                            <p>An item in your wishlist is now on sale!</p>
                            <span class="notification-time">3 days ago</span>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>