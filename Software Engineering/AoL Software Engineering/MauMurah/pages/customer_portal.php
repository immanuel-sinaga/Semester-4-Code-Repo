<?php
session_start();
ob_start();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../core/db.php';
require_once '../core/session.php';

check_login('customer');

$customer_id = $_SESSION['user_id'] ?? null;
$customer_name = $_SESSION['user_name'] ?? 'Customer';
$customer_email = $_SESSION['user_email'] ?? 'customer@example.com';

$section = $_GET['section'] ?? 'home';

include '../includes/header.php';

global $conn;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal - MauMurah</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4769B1;
            --primary-dark: #3a5694;
            --accent-color: #FFC32B;
            --accent-dark: #e6b23c;
            --text-dark: #1a1a1a;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
            --border-color: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            --gradient-primary: linear-gradient(135deg, #4769B1 0%, #6579a5 100%);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--bg-light);
            font-weight: 400;
        }

        .top-section-wrapper {
            background-color: white;
            border-radius: 10px;
            max-width: 1400px; 
            width: 100vh; 
            margin: 1rem auto 0; 
            padding: 0 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            justify-content: flex-start;
        }

        .main-header {
            grid-column: 2;
            justify-self: center; 
            width: 100%;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
            border-radius: var(--border-radius); 
            margin: 0; 
            max-width: none; 
        }

        .header-container {
            max-width: 100%; 
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between; 
            padding: 1rem 1rem; 
            height: 60px; 
        }

        .header-logo {
            height: 50px;
            object-fit: contain;
        }

        .header-nav {
            size-adjust: 100vh;
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .nav-button {
            background: none;
            border: none;
            color: var(--text-dark);
            font-weight: 500; 
            font-size: 0.95rem; 
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
            text-decoration: none;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .nav-button:hover {
            background-color: var(--bg-light);
            color: var(--accent-color); 
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-greeting {
            font-weight: 500;
            color: var(--text-dark);
            font-size: 1.1rem; 
        }

        .logout-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
        }

        .logout-btn:hover {
            background: var(--primary-dark);
        }

        .location-bar, .cart-bar { 
            grid-column: 1; 
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            width: fit-content; 
            flex-shrink: 0; 
        }

        .cart-bar {
            grid-column: 3; 
            justify-self: end; 
            cursor: pointer;
            transition: var(--transition);
        }

        .cart-bar:hover {
            background-color: var(--bg-light);
            color: var(--primary-color);
        }
        
        .location-icon, .cart-icon {
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .location-text, .cart-text {
            font-weight: 500;
            color: var(--text-dark);
            font-size: 1rem; 
        }

        .dropdown-content {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 100vw; 
            max-width: 1400px; 
            top: 100%;
            background-color: var(--primary-color);
            color: white;
            padding: 0 0;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            z-index: 8;
            border-radius: 0 0 20px 20px;
            transition: max-height 1.0s ease, opacity 1.0s ease, padding 1.0s ease;
        }

        .dropdown-content.show {
            max-height: 600px;
            opacity: 1;
            padding: 40px 0;
        }

        .dropdown-inner {
            max-width: 1200px; 
            margin: 0 auto;
            padding: 0 40px;
        }

        .dropdown-layout {
            display: flex;
            align-items: flex-start;
            gap: 40px;
            flex-wrap: wrap;
        }

        .dropdown-text-content {
            flex: 2;
            min-width: 300px;
        }

        .dropdown-image-content {
            flex: 1;
            display: flex;
            justify-content: flex-end;
            align-items: flex-start;
            min-width: 250px;
        }

        .dropdown-inner h2 {
            font-size: 28px;
            margin-top: 5px;
            margin-bottom: 20px;
        }

        .dropdown-inner p {
            margin-bottom: 20px;
        }

        .icon-info-group {
            margin-top: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .icon-row {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .info-icon {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2rem;
            color: white;
        }

        .icon-text {
            flex: 1;
            font-size: 1rem;
            color: white;
        }

        .impact-image {
            max-width: 100%;
            height: auto;
            display: block;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            object-fit: cover;
        }

        .page-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .customer-menu {
            display: flex;
            gap: 0.5rem;
            margin: 2rem auto;
            background: var(--bg-white);
            padding: 0.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            max-width: fit-content;
            transition: all 0.3s ease-in-out; 
            top: 1rem;
        }

        .customer-menu-item {
            text-decoration: none;
            color: var(--text-light);
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: calc(var(--border-radius) - 4px);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .customer-menu-item:hover {
            background-color: var(--bg-light);
            color: var(--accent-color); 
        }

        .customer-menu-item.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .content-header {
            padding: 2rem;
            border-bottom: 1px solid var(--border-color);
            background: var(--gradient-primary);
            color: white;
        }

        .content-header h2 {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .content-header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .content-body {
            padding: 2rem;
        }



        .indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: var(--transition);
        }

        .indicator.active {
            background: white;
        }
        
        .card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .price-section {
            margin: 1rem 0;
        }

        .original-price {
            text-decoration: line-through;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .sale-price {
            color: #dc2626;
            font-weight: 700;
            font-size: 1.2rem;
            margin-right: 0.5rem;
        }

        .discount-badge {
            background: #dc2626;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .vendor-name {
            color: var(--text-light);
            font-size: 0.9rem;
            margin: 0.5rem 0;
        }

        .add-to-cart-btn {
            background: var(--accent-color);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
        }

        .add-to-cart-btn:hover {
            background: var(--accent-dark);
        }

        .tenant-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
            padding: 2rem 0;
            max-width: 800px;
            margin: 0 auto;
        }

        .tenant-card {
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.5rem 1rem;
            background: var(--bg-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .tenant-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .tenant-logo-circle {
            width: 80px;
            height: 80px;
            background: var(--bg-light);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1rem;
            overflow: hidden;
        }

        .tenant-logo-circle img {
            max-width: 70%;
            max-height: 70%;
            object-fit: contain;
        }

        .tenant-name {
            font-weight: 600;
            text-align: center;
            color: var(--text-dark);
        }

        .order-card, .profile-card {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: var(--transition);
        }

        .order-card:hover {
            box-shadow: var(--shadow-md);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .order-id {
            font-weight: 600;
            color: var(--primary-color);
        }

        .order-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .profile-form {
            display: grid;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-dark);
        }

        .form-input {
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(71, 105, 177, 0.1);
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        @media (max-width: 992px) { 
            .dropdown-layout {
                flex-direction: column; 
                align-items: center;
            }
            .dropdown-image-content {
                justify-content: center; 
                margin-top: 2rem; 
            }
        }
        @media (max-width: 768px) {
            .top-section-wrapper {
                grid-template-columns: 1fr; 
                justify-items: flex-start; 
                margin: 0; 
                padding: 1rem; 
                gap: 0.5rem; 
            }

            .main-header {
                grid-column: auto; 
                justify-self: auto; 
                margin: 0; 
                border-radius: 0;
                width: 100%; 
            }
            .header-container {
                padding: 1rem; 
            }
            .location-bar, .cart-bar { 
                grid-column: 100vh; 
                margin: 0;
                width: auto; 
                justify-self: start; 
            }

            .page-container {
                padding: 0 1rem;
            }

            .customer-menu {
                flex-wrap: wrap;
                justify-items: flex-start
            }

            .flash-sale-container {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 2rem;
            }

            .tenant-container {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 1rem;
            }

            .dropdown-content {
                width: 100%; 
                left: 0;
                transform: translateX(0);
                border-radius: 0; 
            }
            .dropdown-inner {
                padding: 0 1rem; 
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="top-section-wrapper">
        <div class="location-bar">
            <i class="fas fa-map-marker-alt location-icon"></i>
            <span class="location-text">BINUS @Anggrek</span>
        </div>

        <header class="main-header">
            <div class="header-container">
                <button class="nav-button" onclick="toggleDropdown()">
                    <i class="fas fa-lightbulb"></i> About App
                </button>
                
                <div class="user-section">
                    <span class="user-greeting">Hello, <?php echo htmlspecialchars($customer_name); ?>!</span>
                    <a href="../core/logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>

            <div class="dropdown-content" id="dropdownContent">
                <div class="dropdown-inner">
                    <div class="dropdown-layout">
                        <div class="dropdown-text-content">
                            <h2>Apa sih <span style="color: var(--accent-color);">MauMurah</span>?</h2>
                            <p>MauMurah hadir buat kamu yang suka makanan enak dengan harga lebih murah! &#127828;&#x2728; Platform kami menghubungkan mahasiswa dengan tenant makanan di kampus untuk mendapatkan deal terbaik setiap hari. Ini bukan sekadar aplikasi, ini adalah masa depan dining kampus yang hemat!</p>
                            <div class="icon-info-group">
                                <div class="icon-row">
                                    <i class="fas fa-building info-icon"></i> <p class="icon-text">We are a campus impact company yang fokus memberikan solusi hemat untuk mahasiswa Indonesia.</p>
                                </div>
                                <div class="icon-row">
                                    <i class="fas fa-bowl-food info-icon"></i> <p class="icon-text">Our mission is to ensure every student has access to affordable, quality food.</p>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-image-content">
                            <img src="../public/images/ImpactReport.png" alt="Impact Report" class="impact-image">
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <a href="payment.html" class="cart-bar">
            <i class="fas fa-shopping-cart cart-icon"></i>
            <span class="cart-text">My Cart</span>
        </a>
    </div>


    <div class="page-container">
        <nav class="customer-menu">
            <a href="customer_portal.php?section=home" class="customer-menu-item <?php echo ($section == 'home') ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="customer_portal.php?section=view_products" class="customer-menu-item <?php echo ($section == 'view_products') ? 'active' : ''; ?>">
                <i class="fas fa-store"></i> View All Products
            </a>
            <a href="customer_portal.php?section=place_order" class="customer-menu-item <?php echo ($section == 'place_order') ? 'active' : ''; ?>">
                <i class="fas fa-plus-circle"></i> Place New Order
            </a>
            <a href="customer_portal.php?section=my_orders" class="customer-menu-item <?php echo ($section == 'my_orders') ? 'active' : ''; ?>">
                <i class="fas fa-shopping-bag"></i> View My Orders
            </a>
        </nav>

        <main class="portal-content fade-in">

        <?php
        switch ($section) {
            case 'home':
                include 'home.php';
                break;

            case 'view_products':
                include 'view_products.php';
                break;

            case 'place_order':
                include 'place_order.php';
                break;
            
            case 'my_orders':
                include 'view_orders.php';
                break;
            
            default:
                echo '<h2>Welcome to your Customer Portal!</h2>';
                echo '<p>Please select an option from the menu above.</p>';
                break;
        }
        ?>
    </div>
</body>
</html>

<?php
include '../includes/footer.php';

if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}

ob_end_flush();
?>