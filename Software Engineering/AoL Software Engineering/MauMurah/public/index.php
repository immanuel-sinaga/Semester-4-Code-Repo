<?php
if (session_status() == PHP_SESSION_NONE) {
    ob_start();
    session_start();
}

include '../core/db.php';
include '../core/session.php';

$action = 'login';

$allowed_actions = ['login', 'register', 'forgot_password'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login_submit'])) {
        include '../pages/login.php';
        exit();
    } elseif (isset($_POST['register_submit'])) {
        include '../pages/register.php';
        exit();
    } elseif (isset($_POST['forgot_password_submit'])) {
        include '../pages/forgot_password.php';
        exit();
    }
}

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'vendor') {
        header("Location: ../pages/vendor_portal.php");
        exit();
    } elseif ($_SESSION['user_type'] === 'customer') {
        header("Location: ../pages/customer_portal.php");
        exit();
    }
}

if (isset($_GET['action'])) {
    $requested_action = $_GET['action'];
    if (in_array($requested_action, $allowed_actions)) {
        $action = $requested_action;
    } else {
        header("Location: index.php?action=login");
        exit();
    }
}

$content_file = '';
switch ($action) {
    case 'register':
        $content_file = '../pages/register.php';
        break;
    case 'forgot_password':
        $content_file = '../pages/forgot_password.php';
        break;
    case 'login':
    default:
        $content_file = '../pages/login.php';
        break;
}

include '../includes/header.php';

if (file_exists($content_file)) {
    if (!($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['login_submit']) || isset($_POST['register_submit']) || isset($_POST['forgot_password_submit'])))) {
        include $content_file;
    }
} else {
    echo "<h1>Page Not Found</h1><p>The requested page could not be found.</p>";
}

include '../includes/footer.php';

if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}

ob_end_flush();
?>