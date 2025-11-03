<?php
global $conn;
$customer_id = $_SESSION['user_id'];

$selected_product_id = '';
$requested_qty = '';
$errors = [];
$success_message = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id_input = $_POST['product_id'] ?? '';
    $qty_input = $_POST['qty'] ?? '';

    if (empty($product_id_input)) {
        $errors[] = "Please select a product.";
    } elseif (!filter_var($product_id_input, FILTER_VALIDATE_INT)) {
        $errors[] = "Invalid product selection.";
    } else {
        $product_id = (int)$product_id_input;
        $selected_product_id = $product_id; 
    }

    if (empty($qty_input)) {
        $errors[] = "Quantity is required.";
    } elseif (!filter_var($qty_input, FILTER_VALIDATE_INT)) {
        $errors[] = "Quantity must be a whole number.";
    } else {
        $qty = (int)$qty_input; 
        $requested_qty = $qty; 
        if ($qty <= 0) {
            $errors[] = "Quantity must be greater than zero.";
        }
    }


    if (empty($errors)) {
        $stmt_product = $conn->prepare("SELECT price, stock_quantity, product_name FROM Products WHERE product_id = ?");
        if ($stmt_product) {
            $stmt_product->bind_param("i", $product_id);
            $stmt_product->execute();
            $stmt_product->bind_result($price, $stock_quantity, $product_name_from_db);
            if (!$stmt_product->fetch()) {
                $errors[] = "Selected product not found.";
            } else {
                if ($stock_quantity < $qty) {
                    $errors[] = "Not enough stock for '" . htmlspecialchars($product_name_from_db) . "'. Available: " . htmlspecialchars($stock_quantity);
                }
            }
            $stmt_product->close();
        } else {
            $errors[] = "Database error preparing product statement: " . htmlspecialchars($conn->error);
        }
    }

    if (empty($errors)) {
        $total = $qty * $price;

        $conn->begin_transaction(); 
        try {
            $stmt_order = $conn->prepare("INSERT INTO Orders (customer_id, total_amount, status) VALUES (?, ?, 'pending')");
            if ($stmt_order) {
                $stmt_order->bind_param("id", $customer_id, $total);
                $stmt_order->execute();
                $order_id = $conn->insert_id;
                $stmt_order->close();
            } else {
                throw new Exception("Error preparing order statement: " . $conn->error);
            }

            $stmt_item = $conn->prepare("INSERT INTO OrderItems (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
            if ($stmt_item) {
                $stmt_item->bind_param("iiid", $order_id, $product_id, $qty, $price);
                $stmt_item->execute();
                $stmt_item->close();
            } else {
                throw new Exception("Error preparing order item statement: " . $conn->error);
            }

            $stmt_stock = $conn->prepare("UPDATE Products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
            if ($stmt_stock) {
                $stmt_stock->bind_param("ii", $qty, $product_id);
                $stmt_stock->execute();
                $stmt_stock->close();
            } else {
                throw new Exception("Error preparing stock update statement: " . $conn->error);
            }


            $conn->commit();
            $success_message = "Order placed successfully! Order ID: " . htmlspecialchars($order_id);
            $selected_product_id = '';
            $requested_qty = '';
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "Error placing order: " . htmlspecialchars($e->getMessage());
        }
    }
}

$products_res = $conn->query("SELECT product_id, product_name, price, stock_quantity FROM Products WHERE stock_quantity > 0 ORDER BY product_name ASC");
?>

    <style>

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 500px;
            max-height: 80vh;
            overflow-y: auto;
            margin: 20px auto; 
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h1 {
            color: #333;
            font-size: 2em;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #666;
            font-size: 0.9em; 
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: bold;
        }

        .form-group input[type="number"],
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%234769B1%22%20d%3D%22M287%2C197.8L154.7%2C65.4c-4.7-4.7-12.3-4.7-17%2C0L5.4%2C197.8c-4.7%2C4.7-4.7%2C12.3%2C0%2C17l14.1%2C14.1c4.7%2C4.7%2C12.3%2C4.7%2C17%2C0l110.6-110.6l110.6%2C110.6c4.7%2C4.7%2C12.3%2C4.7%2C17%2C0l14.1-14.1C291.7%2C210.1%2C291.7%2C202.5%2C287%2C197.8z%22%2F%3E%3C%2Fsvg%3E');
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 12px auto;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4769B1;
            box-shadow: 0 0 0 3px rgba(71, 105, 177, 0.2);
        }

        .form-group input.invalid,
        .form-group select.invalid {
            border-color: #e74c3c;
        }

        .btn-submit {
            width: 70%;
            padding: 15px 20px;
            background-color: #FFC32B;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: block;
            margin: 0 auto;
        }

        .btn-submit:hover {
            background-color: #e6b928;
        }

        .btn-submit:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .error-message {
            color: #e74c3c;
            font-size: 0.8em;
            margin-top: 5px;
            display: block;
        }

        .server-error {
            background: #ffeaea;
            color: #e74c3c;
            padding: 0.75rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #e74c3c;
        }

        .server-success {
            background: #eafaf1;
            color: #27ae60;
            padding: 0.75rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #27ae60;
        }

        .loading {
            display: none;
            text-align: center;
            color: #666;
            margin-top: 1rem;
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 1.5rem;
            }

            .form-header h1 {
                font-size: 1.5rem;
            }
            .btn-submit {
                width: 90%;
            }
        }
    </style>

    <div class="form-container">
        <div class="form-header">
            <h1>Place New Order</h1>
            <p>Select a product and quantity to place your order.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="server-error">
                <h3>Order Submission Errors:</h3>
                <ul style="margin: 0.5rem 0 0 1.5rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif (!empty($success_message)): ?>
            <div class="server-success">
                <p><?php echo htmlspecialchars($success_message); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" id="placeOrderForm" onsubmit="return validateOrderForm()">
            <div class="form-group">
                <label for="product_id">Select Product</label>
                <select name="product_id" id="product_id" required class="<?php echo !empty($errors) && empty($selected_product_id) ? 'invalid' : ''; ?>">
                    <option value="">-- Select a Product --</option>
                    <?php
                    if ($products_res && $products_res->num_rows > 0) {
                        while ($product = $products_res->fetch_assoc()) {
                            $disabled = ($product['stock_quantity'] <= 0) ? 'disabled' : '';
                            $selected = ($selected_product_id == $product['product_id']) ? 'selected' : '';
                            $stock_info = ($product['stock_quantity'] <= 0) ? " (Out of Stock)" : " (Stock: " . htmlspecialchars($product['stock_quantity']) . ")";
                            echo "<option value='" . htmlspecialchars($product['product_id']) . "' {$selected} {$disabled}>"
                                . htmlspecialchars($product['product_name']) . " - Rp. "
                                . htmlspecialchars(number_format($product['price'], 2))
                                . $stock_info
                                . "</option>";
                        }
                    } else {
                        echo "<option value=''>No products available</option>";
                    }
                    ?>
                </select>
                <span id="productIdError" class="error-message"></span>
            </div>

            <div class="form-group">
                <label for="qty">Quantity</label>
                <input
                    name="qty"
                    type="number"
                    id="qty"
                    required
                    min="1"
                    value="<?php echo htmlspecialchars($requested_qty, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="e.g., 1"
                >
                <span id="qtyError" class="error-message"></span>
            </div>

            <button type="submit" class="btn-submit" id="placeOrderBtn">
                Place Order
            </button>

            <div class="loading" id="loading">
                Placing order...
            </div>
        </form>
    </div>

    <script>
    function validateOrderForm() {
      let isValid = true;

      document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
      document.querySelectorAll('select, input').forEach(el => el.classList.remove('invalid'));

      const productIdSelect = document.getElementById('product_id');
      if (!productIdSelect.value) {
        document.getElementById('productIdError').textContent = 'Please select a product.';
        productIdSelect.classList.add('invalid');
        isValid = false;
      } else {
        const selectedOption = productIdSelect.options[productIdSelect.selectedIndex];
        if (selectedOption && selectedOption.disabled) {
            document.getElementById('productIdError').textContent = 'This product is out of stock.';
            productIdSelect.classList.add('invalid');
            isValid = false;
        }
      }

      const qtyInput = document.getElementById('qty');
      const qtyValue = parseInt(qtyInput.value, 10);
      if (!qtyInput.value.trim() || isNaN(qtyValue)) {
        document.getElementById('qtyError').textContent = 'Quantity is required and must be a number.';
        qtyInput.classList.add('invalid');
        isValid = false;
      } else if (qtyValue <= 0) {
        document.getElementById('qtyError').textContent = 'Quantity must be greater than zero.';
        qtyInput.classList.add('invalid');
        isValid = false;
      }

      if (isValid) {
          document.getElementById('placeOrderBtn').textContent = 'Placing Order...';
          document.getElementById('placeOrderBtn').disabled = true;
          document.getElementById('loading').style.display = 'block';
      }

      return isValid;
    }
  </script>