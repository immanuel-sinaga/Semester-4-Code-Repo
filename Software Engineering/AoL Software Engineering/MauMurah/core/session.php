<?php
/**
 * @param string|null
 */
function check_login($required_type = null) {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
        header("Location: /ecommerce/public/index.php?action=login");
        exit(); 
    }

    if ($required_type !== null && $_SESSION['user_type'] !== $required_type) {

        if ($_SESSION['user_type'] === 'customer') {
            header("Location: /ecommerce/pages/customer_portal.php");
        } elseif ($_SESSION['user_type'] === 'vendor') {
            header("Location: /ecommerce/pages/vendor_portal.php");
        }
        else {
            header("Location: /ecommerce/public/index.php?action=login");
        }
        exit();
    }
}
?>
