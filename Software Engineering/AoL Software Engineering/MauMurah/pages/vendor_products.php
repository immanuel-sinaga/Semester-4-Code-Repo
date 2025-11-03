<?php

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

        .product-list {
            display: grid;
            gap: 1.5rem;
        }

        .product-item {
            background: #fdfdfd; 
            padding: 1.5rem;
            border-radius: 10px; 
            border: 1px solid #e9e9e9; 
            text-align: left;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); 
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .product-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .product-item h2 {
            color: #333;
            font-size: 1.6em;
            margin-bottom: 0.8rem;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 0.5rem;
        }

        .product-item p {
            color: #555;
            margin-bottom: 0.4rem;
            font-size: 0.95em;
        }

        .product-item strong {
            color: #333;
        }

        .no-products {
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

        @media (max-width: 480px) {
            .container {
                padding: 1.5rem;
            }

            .header h1 {
                font-size: 1.5em;
            }

            .product-item h2 {
                font-size: 1.4em;
            }
        }
    </style>

    <div class="container">
        <div class="header">
            <h1>My Products</h1>
            <p>Here's a list of all products you have added.</p>
        </div>

        <?php
        global $conn;
        $stmt = $conn->prepare("SELECT product_id, product_name, description, price, stock_quantity FROM Products WHERE vendor_id = ? ORDER BY product_name ASC");
        if ($stmt) {
            $stmt->bind_param("i", $vendor_id);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                echo '<div class="product-list">';
                while ($row = $res->fetch_assoc()) {
                    echo '<div class="product-item">';
                    echo '<h2>' . htmlspecialchars($row['product_name']) . ' <small>(ID: ' . htmlspecialchars($row['product_id']) . ')</small></h2>';
                    echo '<p><strong>Description:</strong> ' . htmlspecialchars($row['description']) . '</p>';
                    echo '<p><strong>Price:</strong> Rp.' . htmlspecialchars(number_format($row['price'], 2)) . '</p>';
                    echo '<p><strong>Stock:</strong> ' . htmlspecialchars($row['stock_quantity']) . '</p>';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo '<div class="no-products">';
                echo '<p>You haven\'t added any products yet.</p>';
                echo '</div>';
            }
            $stmt->close();
        } else {
            echo '<div class="server-error">';
            echo '<p>Error preparing product data: ' . htmlspecialchars($conn->error) . '</p>';
            echo '</div>';
        }
        ?>
    </div>