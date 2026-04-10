<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user info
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
    <title>ReBuy - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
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
                <a href="dashboard.php" class="nav-item active">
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
                    <input type="text" placeholder="Search products...">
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

            <!-- Banner -->
            <section class="banner">
                <div class="banner-content">
                    <h1>Summer <br> <span>SALE</span></h1>
                    <p>Hot summer collection is now live!</p>
                    <button class="banner-btn">Shop Now</button>
                </div>
                <div class="banner-badge">50%</div>
                <div class="banner-decoration">
                    <i class="fas fa-leaf"></i>
                </div>
            </section>

            <!-- Category Section -->
            <section class="category-section">
                <h3>CATEGORY</h3>
                <div class="category-tabs">
                    <button class="category-tab active" data-category="all">All</button>
                    <button class="category-tab" data-category="electronics">Electronics</button>
                    <button class="category-tab" data-category="fashion">Fashion</button>
                    <button class="category-tab" data-category="accessories">Accessories</button>
                    <button class="category-tab" data-category="home">Home</button>
                </div>
            </section>

            <!-- Products Grid -->
            <section class="products-section">
                <div class="products-grid">
                    <!-- Product Card 1 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://via.placeholder.com/200" alt="Product">
                            <span class="discount-badge">-30%</span>
                        </div>
                        <div class="product-info">
                            <h4>Product Name</h4>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span>(128)</span>
                            </div>
                            <div class="price">
                                <span class="current-price">₱ 999.99</span>
                                <span class="original-price">₱ 1,429.99</span>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 2 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://via.placeholder.com/200" alt="Product">
                            <span class="discount-badge">-25%</span>
                        </div>
                        <div class="product-info">
                            <h4>Product Name</h4>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span>(256)</span>
                            </div>
                            <div class="price">
                                <span class="current-price">₱ 1,499.99</span>
                                <span class="original-price">₱ 1,999.99</span>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 3 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://via.placeholder.com/200" alt="Product">
                            <span class="discount-badge">-20%</span>
                        </div>
                        <div class="product-info">
                            <h4>Product Name</h4>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span>(89)</span>
                            </div>
                            <div class="price">
                                <span class="current-price">₱ 2,999.99</span>
                                <span class="original-price">₱ 3,749.99</span>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 4 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://via.placeholder.com/200" alt="Product">
                            <span class="discount-badge">-35%</span>
                        </div>
                        <div class="product-info">
                            <h4>Product Name</h4>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span>(142)</span>
                            </div>
                            <div class="price">
                                <span class="current-price">₱ 799.99</span>
                                <span class="original-price">₱ 1,229.99</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Set active nav item based on current page
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop();
            const navItems = document.querySelectorAll('.nav-item');
            
            navItems.forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('href') === currentPage || 
                    (currentPage === '' && item.getAttribute('href') === 'dashboard.php')) {
                    item.classList.add('active');
                }
            });

            // Category filter functionality
            const categoryTabs = document.querySelectorAll('.category-tab');
            categoryTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    categoryTabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    // Add your category filter logic here
                });
            });
        });
    </script>
</body>
</html>