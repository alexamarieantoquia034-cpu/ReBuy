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
    <title>Orders - ReBuy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/sidebar.css">
    <link rel="stylesheet" href="../css/orders.css">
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
                <a href="orders.php" class="nav-item active">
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
                    <input type="text" placeholder="Search orders...">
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
                <h2>My Orders</h2>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#12345</td>
                            <td>April 10, 2026</td>
                            <td>₱ 2,500.00</td>
                            <td><span class="status-badge delivered">Delivered</span></td>
                            <td>
                                <div class="order-actions">
                                    <button class="order-btn">View</button>
                                    <button class="order-btn">Reorder</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#12344</td>
                            <td>April 8, 2026</td>
                            <td>₱ 1,800.00</td>
                            <td><span class="status-badge shipping">Shipping</span></td>
                            <td>
                                <div class="order-actions">
                                    <button class="order-btn">Track</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#12343</td>
                            <td>April 5, 2026</td>
                            <td>₱ 3,200.00</td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td>
                                <div class="order-actions">
                                    <button class="order-btn">View</button>
                                    <button class="order-btn danger">Cancel</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>
</html>