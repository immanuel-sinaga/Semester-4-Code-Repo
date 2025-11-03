<?php

global $conn;
$vendor_id = $_SESSION['user_id'];
?>

    <style>
   
        .container { 
            background: white;
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15); 
            width: 100%;
            max-width: 800px; 
            max-height: 80vh;
            overflow-y: auto;
            margin: 20px auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .header h1 {
            color: #333;
            font-size: 2em;
            margin-bottom: 0.5rem;
        }
        
        .header p {
            color: #666;
            font-size: 0.9em;
        }

        .order-list {
            display: grid;
            gap: 1.5rem;
        }

        .order-item {
            background: #fdfdfd; 
            padding: 1.5rem;
            border-radius: 10px; 
            border: 1px solid #e9e9e9; 
            text-align: left;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .order-item h2 {
            color: #333;
            font-size: 1.6em;
            margin-bottom: 0.8rem;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 0.5rem;
        }
        
        .order-item h4 {
            color: #444;
            font-size: 1.1em;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }

        .order-item p {
            color: #555;
            margin-bottom: 0.4rem;
            font-size: 0.95em;
        }

        .order-item strong {
            color: #333;
        }

        .order-item ul {
            list-style: none;
            padding-left: 0;
            margin-top: 0.5rem;
            border-top: 1px dashed #eee;
            padding-top: 0.5rem;
        }

        .order-item ul li {
            background: #f4f4f4;
            margin-bottom: 0.5rem;
            padding: 0.6rem 1rem;
            border-radius: 5px;
            font-size: 0.9em;
            color: #333;
        }
        
        .no-orders {
            text-align: center;
            color: #666;
            padding: 2rem;
            font-size: 1.1em;
        }
        
        .server-error {
            background: #ffeaea;
            color: #e74c3c;
            padding: 0.75rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #e74c3c;
        }

        .mark-done-btn {
            background-color: #28a745; /* Green */
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9em;
            margin-top: 1rem;
            transition: background-color 0.3s ease;
        }

        .mark-done-btn:hover {
            background-color: #218838;
        }

        .mark-done-btn:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }

        .status-badge {
            display: inline-block;
            padding: 0.3em 0.6em;
            margin-left: 0.5em;
            border-radius: 0.25em;
            font-size: 0.8em;
            font-weight: bold;
            color: white;
            background-color: #4769B1; 
        }
        .status-badge.pending { background-color: #FFC32B; color: #333; }
        .status-badge.paid { background-color: #17a2b8; } 
        .status-badge.done { background-color: #28a745; } 


        @media (max-width: 480px) {
            .container {
                padding: 1.5rem;
            }
            
            .header h1 {
                font-size: 1.5em;
            }

            .order-item h2 {
                font-size: 1.4em;
            }

            .order-item h4 {
                font-size: 1em;
            }
        }
    </style>

    <div class="container">
        <div class="header">
            <h1>Orders for My Products</h1>
            <p>Here's a list of orders that include products from your shop.</p>
        </div>

        <?php
        $stmt = $conn->prepare("
            SELECT o.order_id, o.order_date, o.status, o.total_amount, o.customer_marked_done, o.vendor_marked_done
            FROM Orders o
            JOIN OrderItems oi ON o.order_id = oi.order_id
            JOIN Products p ON oi.product_id = p.product_id
            WHERE p.vendor_id = ?
            GROUP BY o.order_id -- Group by order_id to avoid duplicate orders if multiple products from same vendor in one order
            ORDER BY o.order_date DESC
        ");
        
        if ($stmt) {
            $stmt->bind_param("i", $vendor_id);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                echo '<div class="order-list">';
                while ($row = $res->fetch_assoc()) {
                    echo '<div class="order-item">';
                    echo '<h2>Order ID: ' . htmlspecialchars($row['order_id']) . '</h2>';
                    echo '<p><strong>Order Date:</strong> ' . htmlspecialchars($row['order_date']) . '</p>';
                    echo '<p><strong>Status:</strong> <span class="status-badge ' . htmlspecialchars($row['status']) . '">' . htmlspecialchars(ucfirst($row['status'])) . '</span></p>';
                    echo '<p><strong>Total Amount:</strong> $' . htmlspecialchars(number_format($row['total_amount'], 2)) . '</p>';

                    if ($row['customer_marked_done']) {
                        echo '<p style="color: #28a745; font-weight: bold;">Customer has marked this order as completed.</p>';
                    } else {
                        echo '<p style="color: #e74c3c; font-weight: bold;">Customer has NOT yet marked this order as completed.</p>';
                    }

                    if ($row['status'] !== 'done' && !$row['vendor_marked_done']) {
                        echo '<form action="update_order_status.php" method="POST" style="display:inline;">';
                        echo '<input type="hidden" name="order_id" value="' . htmlspecialchars($row['order_id']) . '">';
                        echo '<input type="hidden" name="user_type" value="vendor">';
                        echo '<button type="submit" class="mark-done-btn">Mark as Done</button>';
                        echo '</form>';
                    } elseif ($row['vendor_marked_done']) {
                        echo '<p style="color: #28a745; font-weight: bold;">You have marked this order as done.</p>';
                    }

                    $stmt_items = $conn->prepare("
                        SELECT oi.quantity, oi.unit_price, p.product_name 
                        FROM OrderItems oi 
                        JOIN Products p ON oi.product_id = p.product_id 
                        WHERE oi.order_id = ? AND p.vendor_id = ?
                    ");
                    
                    if ($stmt_items) {
                        $stmt_items->bind_param("ii", $row['order_id'], $vendor_id);
                        $stmt_items->execute();
                        $items_res = $stmt_items->get_result();

                        if ($items_res->num_rows > 0) {
                            echo '<h4>Items from your shop in this order:</h4><ul>';
                            while ($item = $items_res->fetch_assoc()) {
                                echo '<li>' . htmlspecialchars($item['product_name']) . ' (Qty: ' . htmlspecialchars($item['quantity']) . ', Unit Price: Rp.' . htmlspecialchars(number_format($item['unit_price'], 2)) . ')</li>';
                            }
                            echo '</ul>';
                        } else {
                            echo '<p>No products from your shop found in this order (this shouldn\'t happen if the main query is correct).</p>';
                        }
                        $stmt_items->close();
                    } else {
                        echo '<div class="server-error"><p>Error preparing item statement: ' . htmlspecialchars($conn->error) . '</p></div>';
                    }
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo '<div class="no-orders">';
                echo '<p>No orders found for your products.</p>';
                echo '</div>';
            }
            $stmt->close();
        } else {
            echo '<div class="server-error"><p>Error preparing order statement: ' . htmlspecialchars($conn->error) . '</p></div>';
        }
        ?>
    </div>