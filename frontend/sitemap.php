<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StockWise - Sitemap</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            color: #172b4d;
        }

        /* Navigation */
        .navbar {
            background: #173b75;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
        }

        .navbar a:hover {
            color: #a9c9ff;
        }

        /* Main Container */
        .container {
            max-width: 1100px;
            margin: 60px auto;
            padding: 20px;
        }

        .page-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .page-title h1 {
            font-size: 36px;
            color: #173b75;
            margin-bottom: 12px;
        }

        .page-title p {
            color: #64748b;
        }

        /* Sitemap Layout */
        .sitemap-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .sitemap-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .sitemap-card h2 {
            color: #173b75;
            font-size: 21px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5eaf2;
        }

        .sitemap-card ul {
            list-style: none;
        }

        .sitemap-card li {
            margin: 15px 0;
        }

        .sitemap-card a {
            color: #475569;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        .sitemap-card a:hover {
            color: #2563eb;
            padding-left: 6px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 25px;
            background: #173b75;
            color: white;
            margin-top: 60px;
        }

        /* Responsive */
        @media (max-width: 650px) {
            .sitemap-grid {
                grid-template-columns: 1fr;
            }

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .navbar a {
                margin: 5px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="index.php" class="logo">StockWise</a>

        <div>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="about.php">About</a>
            <a href="cart.php">Cart</a>
            <a href="sitemap.php">Sitemap</a>
        </div>
    </nav>

    <!-- Sitemap Content -->
    <main class="container">

        <div class="page-title">
            <h1>Website Sitemap</h1>
            <p>Explore the complete structure of the StockWise website.</p>
        </div>

        <div class="sitemap-grid">

            <!-- Customer Section -->
            <div class="sitemap-card">
                <h2>Customer Pages</h2>
                <ul>
                    <li><a href="index.php">→ Home</a></li>
                    <li><a href="products.php">→ Products</a></li>
                    <li><a href="product-details.php">→ Product Details</a></li>
                    <li><a href="about.php">→ About Us</a></li>
                    <li><a href="cart.php">→ Shopping Cart</a></li>
                    <li><a href="checkout.php">→ Checkout</a></li>
                    <li><a href="order-confirmation.php">→ Order Confirmation</a></li>
                    <li><a href="order-history.html">→ Order History</a></li>
                </ul>
            </div>

            <!-- Account Section -->
            <div class="sitemap-card">
                <h2>Account Pages</h2>
                <ul>
                    <li><a href="../login.php">→ Login</a></li>
                    <li><a href="../register.php">→ Register</a></li>
                    <li><a href="../logout.php">→ Logout</a></li>
                    <li><a href="../index.php">→ Dashboard</a></li>
                </ul>
            </div>

            <!-- Admin Section -->
            <div class="sitemap-card">
                <h2>Admin Pages</h2>
                <ul>
                    <li><a href="admin.php">→ Admin Dashboard</a></li>
                    <li><a href="admin.php#products">→ Manage Products</a></li>
                    <li><a href="admin.php#categories">→ Manage Categories</a></li>
                    <li><a href="admin.php#orders">→ Manage Orders</a></li>
                    <li><a href="admin.php#inventory">→ Inventory Management</a></li>
                    <li><a href="admin.php#reports">→ Reports</a></li>
                </ul>
            </div>

            <!-- Shopping Section -->
            <div class="sitemap-card">
                <h2>Shopping Process</h2>
                <ul>
                    <li><a href="products.php">→ Browse Products</a></li>
                    <li><a href="product-details.php">→ View Product Details</a></li>
                    <li><a href="cart.php">→ Add to Cart</a></li>
                    <li><a href="checkout.php">→ Place Order</a></li>
                    <li><a href="order-confirmation.php">→ Order Confirmation</a></li>
                </ul>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>©️ 2026 StockWise. All Rights Reserved.</p>
    </footer>

</body>
</html>