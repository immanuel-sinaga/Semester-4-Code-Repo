<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../core/session.php';
include '../core/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/index.php');
    exit();
}

$order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
$user_type = isset($_POST['user_type']) ? trim($_POST['user_type']) : '';

if (!$order_id || ($user_type !== 'customer' && $user_type !== 'vendor')) {
    $_SESSION['error_message'] = "Invalid request to update order status.";
    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'vendor') {
        header('Location: vendor_orders.php');
    } else {
        header('Location: customer_portal.php?section=my_orders');
    }
    exit();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== $user_type) {
    $_SESSION['error_message'] = "Unauthorized access to update order status.";
    header('Location: ../public/index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if (!$conn) {
    $_SESSION['error_message'] = "Database connection failed.";
    header('Location: customer_portal.php?section=my_orders');
    exit();
}

$success = false;

$conn->begin_transaction();

try {
    if ($user_type === 'customer') {
        $stmt_verify = $conn->prepare("SELECT customer_id, status FROM Orders WHERE order_id = ?");
        $stmt_verify->bind_param("i", $order_id);
        $stmt_verify->execute();
        $res_verify = $stmt_verify->get_result();
        $order_data = $res_verify->fetch_assoc();
        $stmt_verify->close();

        if (!$order_data || $order_data['customer_id'] != $user_id) {
            throw new Exception("Order not found or does not belong to this customer.");
        }
        if ($order_data['status'] === 'done') {
             throw new Exception("Order is already marked as done and cannot be changed.");
        }

        $stmt = $conn->prepare("UPDATE Orders SET customer_marked_done = TRUE WHERE order_id = ? AND customer_id = ? AND status != 'done'");
        $stmt->bind_param("ii", $order_id, $user_id);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            if ($stmt->error) {
                throw new Exception("Database error updating customer status: " . $stmt->error);
            } else {
                throw new Exception("Order status for customer was not updated. It might already be marked or the order is completed.");
            }
        }
        $stmt->close();

        $stmt_check = $conn->prepare("SELECT customer_marked_done, vendor_marked_done FROM Orders WHERE order_id = ?");
        $stmt_check->bind_param("i", $order_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $current_flags = $result_check->fetch_assoc();
        $stmt_check->close();

        if ($current_flags['customer_marked_done'] && $current_flags['vendor_marked_done']) {
            $stmt_final_status = $conn->prepare("UPDATE Orders SET status = 'done' WHERE order_id = ?");
            $stmt_final_status->bind_param("i", $order_id);
            $stmt_final_status->execute();
            $stmt_final_status->close();
            $_SESSION['success_message'] = "Order " . $order_id . " marked as done by you. Since the vendor also marked it done, the order is now fully completed!";
        } else {
            $_SESSION['success_message'] = "Order " . $order_id . " marked as done by you. Waiting for vendor confirmation.";
        }
        $success = true;

    } elseif ($user_type === 'vendor') {
        $stmt_verify = $conn->prepare("
            SELECT o.status, o.vendor_marked_done
            FROM Orders o
            JOIN OrderItems oi ON o.order_id = oi.order_id
            JOIN Products p ON oi.product_id = p.product_id
            WHERE o.order_id = ? AND p.vendor_id = ?
            LIMIT 1
        ");
        $stmt_verify->bind_param("ii", $order_id, $user_id);
        $stmt_verify->execute();
        $res_verify = $stmt_verify->get_result();
        $order_data = $res_verify->fetch_assoc();
        $stmt_verify->close();

        if (!$order_data) {
            throw new Exception("Order not found or does not contain products from your shop.");
        }
        if ($order_data['status'] === 'done') {
             throw new Exception("Order is already marked as done and cannot be changed.");
        }
        if ($order_data['vendor_marked_done']) {
             throw new Exception("You have already marked this order as done.");
        }

        $stmt = $conn->prepare("UPDATE Orders SET vendor_marked_done = TRUE WHERE order_id = ? AND status != 'done'");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            if ($stmt->error) {
                throw new Exception("Database error updating vendor status: " . $stmt->error);
            } else {
                throw new Exception("Order status for vendor was not updated. It might already be marked or the order is completed.");
            }
        }
        $stmt->close();

        $stmt_check = $conn->prepare("SELECT customer_marked_done, vendor_marked_done FROM Orders WHERE order_id = ?");
        $stmt_check->bind_param("i", $order_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $current_flags = $result_check->fetch_assoc();
        $stmt_check->close();

        if ($current_flags['customer_marked_done'] && $current_flags['vendor_marked_done']) {
            $stmt_final_status = $conn->prepare("UPDATE Orders SET status = 'done' WHERE order_id = ?");
            $stmt_final_status->bind_param("i", $order_id);
            $stmt_final_status->execute();
            $stmt_final_status->close();
            $_SESSION['success_message'] = "Order " . $order_id . " marked as done by you. Since the customer also marked it done, the order is now fully completed!";
        } else {
            $_SESSION['success_message'] = "Order " . $order_id . " marked as done by you. Waiting for customer confirmation.";
        }
        $success = true;

    } else {
        throw new Exception("Invalid user type specified.");
    }

    $conn->commit();

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error_message'] = "Failed to update order status: " . $e->getMessage();
    error_log("Order Status Update Error: " . $e->getMessage());
} finally {
    $conn->close();
    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'vendor') {
        header('Location: vendor_portal.php?section=vendor_orders');
    } else {
        header('Location: customer_portal.php?section=my_orders');
    }
    exit();
}
?>