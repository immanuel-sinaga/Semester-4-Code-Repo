<?php
$vendor_id = $_SESSION['user_id']; 
?>

<style>
    .container-products {
        background: white;
        padding: 50px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 1200px;
        margin: 20px auto;
    }

    .products-header {
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .products-header h1 {
        color: #333;
        font-size: 2em;
        margin-bottom: 0.5rem;
    }

    .products-header p {
        color: #666;
        font-size: 0.9em;
    }

    .product-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .product-item {
        background:rgb(248, 233, 211);
        padding: 1.5rem;
        border-radius: 10px;
        border: 1px solid #e9e9e9;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
    }

    .product-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .product-item h2 {
        color: #333;
        font-size: 1.5em;
        margin-top: 0;
        margin-bottom: 0.8rem;
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 0.5rem;
    }

    .product-item h2 small {
        font-size: 0.6em;
        color: #888;
        font-weight: normal;
    }

    .product-item p {
        color: #555;
        margin-bottom: 0.5rem;
        font-size: 0.95em;
        line-height: 1.5;
    }
    
    .product-item .description {
        flex-grow: 1; 
    }

    .product-item strong {
        color: #333;
    }

    .no-products {
        text-align: center;
        color: #666;
        padding: 3rem;
        font-size: 1.1em;
        background-color: #f9f9f9;
        border: 1px dashed #ddd;
        border-radius: 10px;
    }

    .server-error {
        background: #ffeaea;
        color: #e74c3c;
        padding: 1rem;
        border-radius: 5px;
        border-left: 4px solid #e74c3c;
    }

    @media (max-width: 768px) {
        .container-products {
            padding: 2rem;
        }
    }

    @media (max-width: 480px) {
        .container-products {
            padding: 1.5rem;
        }

        .products-header h1 {
            font-size: 0.5em;
        }

        .product-item h2 {
            font-size: 0.3em;
        }
    }
</style>

<div class="container-products">
    <div class="products-header">
        <h1>Don't forget to order!</h1>
        <p>This is the product of FoodPrint @Binus Anggrek.</p>
    </div>

    <?php
    global $conn; 
    
    $stmt = $conn->prepare("SELECT product_id, product_name, description, price, stock_quantity FROM Products WHERE vendor_id = ? ORDER BY product_name ASC");
    
    if ($stmt) {
        $stmt->bind_param("i", $vendor_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo '<div class="product-list">';

            while ($row = $result->fetch_assoc()) {
                echo '<div class="product-item">';
                
                echo '<h2>' . htmlspecialchars($row['product_name']) . ' <small>(ID: ' . htmlspecialchars($row['product_id']) . ')</small></h2>';

                echo '<p class="description"><strong>Description:</strong> ' . htmlspecialchars($row['description']) . '</p>';
                
                echo '<p><strong>Price:</strong> Rp. ' . htmlspecialchars(number_format($row['price'], 0, ',', '.')) . '</p>';
                
                echo '<p><strong>Stock:</strong> ' . htmlspecialchars($row['stock_quantity']) . '</p>';

                echo '</div>';
            }
            
            echo '</div>';
        } else {
            echo '<div class="no-products">';
            echo '<p>You haven\'t added any products yet. Click "Add Product" to get started!</p>';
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