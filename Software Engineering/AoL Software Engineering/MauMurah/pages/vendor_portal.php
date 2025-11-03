<?php
session_start();
ob_start();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../core/db.php';
require_once '../core/session.php';

check_login('vendor');

$vendor_id = $_SESSION['user_id'] ?? null;
$shop_name = $_SESSION['user_name'] ?? 'Vendor';

$section = $_GET['section'] ?? 'add_product';

include '../includes/header.php';

global $conn;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Portal - MauMurah</title>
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
            max-width: 1400px;
            margin: 1rem auto; 
            padding: 0 2rem; 
            display: grid; 
            grid-template-columns: auto 1fr auto; 
            align-items: center; 
            gap: 1rem;
        }

        .main-header {
            width: fit-content; 
            position: sticky;
            top: 1rem; 
            background: var(--bg-white);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            z-index: 1000;
            box-shadow: var(--shadow-sm);
            border-radius: var(--border-radius); 
            margin: 0; 
            max-width: none; 
            padding: 0.5rem 1rem; 
            height: auto; 
        }
    

        .header-container {
            all: unset;
            display: contents;
        }


        .header-logo {
            height: 50px;
            object-fit: contain;
        }

        .header-nav { 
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
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background: var(--bg-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            width: fit-content; 
            flex-shrink: 0; 
        }

        .cart-bar { 
            grid-column: 3; 
            justify-self: end; 
            cursor: default;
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

        .page-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .vendor-menu {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin: 2rem auto;
            background: var(--bg-white);
            padding: 0.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            max-width: fit-content;
        }

        .vendor-menu-item {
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

        .vendor-menu-item:hover {
            background-color: var(--bg-light);
            color: var(--accent-color);
        }

        .vendor-menu-item.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .portal-content {
            overflow: hidden;
            margin-bottom: 2rem;
            padding: 2rem; 
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-dark);
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-input:focus, .form-textarea:focus {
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

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
            text-align: left;
        }

        .data-table th, .data-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table th {
            background-color: var(--bg-light);
            font-weight: 600;
            color: var(--text-dark);
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .data-table tbody tr:hover {
            background-color: rgba(71, 105, 177, 0.05);
        }

        .action-links a {
            color: var(--primary-color);
            text-decoration: none;
            margin-right: 1rem;
        }

        .action-links a:hover {
            text-decoration: underline;
        }

        .status-badge {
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
                justify-content: center; 
            }
            .location-bar, .cart-bar {
                grid-column: auto; 
                margin: 0; 
                width: auto; 
                justify-self: start; 
            }

            .page-container {
                padding: 0 1rem;
            }

            .vendor-menu {
                flex-wrap: wrap;
                justify-content: flex-start;
            }

            .main-footer {
                border-radius: 0; 
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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
                <div class="user-section">
                    <span class="user-greeting">Welcome, <?php echo htmlspecialchars($shop_name); ?>!</span>
                    <a href="../core/logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </header>
    </div>

    <div class="page-container">
        <nav class="vendor-menu">
            <a href="vendor_portal.php?section=add_product" class="vendor-menu-item <?php echo ($section == 'add_product') ? 'active' : ''; ?>">
                <i class="fas fa-plus-circle"></i> Add New Product
            </a>
            <a href="vendor_portal.php?section=vendor_products" class="vendor-menu-item <?php echo ($section == 'vendor_products') ? 'active' : ''; ?>">
                <i class="fas fa-box"></i> View My Products
            </a>
            <a href="vendor_portal.php?section=vendor_orders" class="vendor-menu-item <?php echo ($section == 'vendor_orders') ? 'active' : ''; ?>">
                <i class="fas fa-clipboard-list"></i> View Orders for My Products
            </a>
        </nav>

        <main class="portal-content fade-in">
            <?php
            switch ($section) {
                case 'add_product':
                    include 'add_product.php';
                    break;
                case 'vendor_products':
                    include 'vendor_products.php';
                    break;
                case 'vendor_orders':
                    include 'vendor_orders.php';
                    break;
                case 'update_order_status':
                    include 'update_order_status.php';
                    break;
                default:
                    echo '<h2>Vendor Dashboard</h2>';
                    echo '<p>Welcome to your vendor portal, ' . htmlspecialchars($shop_name) . '!</p>';
                    echo '<p>Please select an option from the menu above to manage your products and orders.</p>';
                    break;
            }
            ?>
        </main>
    </div>

    <footer class="main-footer">
        <div class="page-container">
            <p>&copy; 2025 MauMurah. All rights reserved.</p>
            <p>Connecting students with affordable campus dining.</p>
            <div style="margin-top: 1rem;">
                <a href="mailto:support@maumurah.com" style="color: var(--accent-color); text-decoration: none;">Contact Us</a> |
                <a href="terms.html" style="color: var(--accent-color); text-decoration: none;">Terms of Service</a> |
                <a href="privacy.html" style="color: var(--accent-color); text-decoration: none;">Privacy Policy</a>
            </div>
        </div>
    </footer>


<?php
include '../includes/footer.php';

if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}

ob_end_flush();
?>