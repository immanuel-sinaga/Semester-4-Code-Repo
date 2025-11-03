<?php
$name = '';
$desc = '';
$price = '';
$stock = '';
$success_message = '';
$errors = [];

global $conn;
global $vendor_id;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['desc'] ?? '');
    $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
    $stock = filter_var($_POST['stock'] ?? '', FILTER_VALIDATE_INT);

    if (empty($name)) {
        $errors[] = "Product Name is required.";
    } elseif (strlen($name) < 3 || strlen($name) > 100) {
        $errors[] = "Product Name must be between 3 and 100 characters.";
    }

    if (strlen($desc) > 500) {
        $errors[] = "Description cannot exceed 500 characters.";
    }

    if ($price === false || $price === null) {
        $errors[] = "Price is required and must be a valid number.";
    } elseif ($price <= 0) {
        $errors[] = "Price must be greater than zero.";
    } elseif ($price > 9999999.99) {
        $errors[] = "Price is too high.";
    }

    if ($stock === false || $stock === null) { 
        $errors[] = "Stock quantity is required and must be a whole number.";
    } elseif ($stock < 0) {
        $errors[] = "Stock quantity cannot be negative.";
    } elseif ($stock > 2147483647) { 
        $errors[] = "Stock quantity is too high.";
    }

    if (!empty($errors)) {
    } else {
        $stmt = $conn->prepare("INSERT INTO Products (vendor_id, product_name, description, price, stock_quantity) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("issdi", $vendor_id, $name, $desc, $price, $stock);
            if ($stmt->execute()) {
                $success_message = "Product added successfully!";
                $name = ''; $desc = ''; $price = ''; $stock = '';
            } else {
                $errors[] = "Error adding product: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = "Database error preparing statement: " . $conn->error;
        }
    }
}
?>

    <style>
        *, *::before, *::after {
        box-sizing: border-box;
        }
        
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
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
        
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e1e5e9;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #FFC32B;
            box-shadow: 0 0 0 3px rgba(255, 195, 43, 0.3);
        }
        
        .form-group input.invalid,
        .form-group textarea.invalid {
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.3);
        }
        
        .btn-submit {
            width: fit-content;
            display: block;
            margin: 0 auto;
            padding: 15px 20px;
            background-color: #FFC32B;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .btn-submit:hover {
            background-color: #e6b928;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-submit:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .error-message {
            color: #e74c3c;
            font-size: 0.8em;
            margin-top: 0.25rem;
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
        
        .form-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e1e5e9;
        }
        
        .form-footer a {
            color: #4769B1;
            text-decoration: none;
            font-weight: bold;
            transition: text-decoration 0.2s ease, color 0.2s ease;
        }
        
        .form-footer a:hover {
            text-decoration: underline;
            color: #335599;
        }
        
        .loading {
            display: none;
            text-align: center;
            color: #666;
            margin-top: 1rem;
            font-weight: bold;
        }
        
        @media (max-width: 480px) {
            .form-container {
                padding: 1.5rem;
            }
            
            .form-header h1 {
                font-size: 1.5em;
            }
        }
    </style>

    <div class="form-container">
        <div class="form-header">
            <h1>Add New Product</h1>
            <p>Fill in the details for your product</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="server-error">
                <h3>Product Submission Errors:</h3>
                <ul style="margin: 0.5rem 0 0 1.5rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif (isset($success_message) && $success_message !== ''): ?>
            <div class="server-success">
                <p><?php echo htmlspecialchars($success_message); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" id="addProductForm" onsubmit="return validateAddProductForm()">
            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input
                    name="name"
                    type="text"
                    id="product_name"
                    required
                    value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="e.g., Nasi Padang"
                >
                <span id="productNameError" class="error-message"></span>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea
                    name="desc"
                    id="description"
                    placeholder="A brief description of your product..."
                ><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></textarea>
                <span id="descriptionError" class="error-message"></span>
            </div>

            <div class="form-group">
                <label for="price">Price (IDR)</label>
                <input
                    name="price"
                    type="number"
                    step="0.01"
                    id="price"
                    required
                    min="0.01"
                    value="<?php echo htmlspecialchars($price, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="e.g., 10.000"
                >
                <span id="priceError" class="error-message"></span>
            </div>

            <div class="form-group">
                <label for="stock">Stock Quantity</label>
                <input
                    name="stock"
                    type="number"
                    id="stock"
                    required
                    min="0"
                    value="<?php echo htmlspecialchars($stock, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="e.g., 100"
                >
                <span id="stockError" class="error-message"></span>
            </div>

            <button type="submit" class="btn-submit" id="addProductBtn">
                Add Product
            </button>

            <div class="loading" id="loading">
                Adding product...
            </div>
        </form>

        <div class="form-footer">
        </div>
    </div>

    <script>
    function validateAddProductForm() {
      let isValid = true;

      document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
      document.querySelectorAll('input, textarea').forEach(el => el.classList.remove('invalid'));

      const productNameInput = document.getElementById('product_name');
      if (!productNameInput.value.trim()) {
        document.getElementById('productNameError').textContent = 'Product Name is required.';
        productNameInput.classList.add('invalid');
        isValid = false;
      } else if (productNameInput.value.trim().length < 3 || productNameInput.value.trim().length > 100) {
        document.getElementById('productNameError').textContent = 'Product Name must be between 3 and 100 characters.';
        productNameInput.classList.add('invalid');
        isValid = false;
      }

      const descriptionInput = document.getElementById('description');
      if (descriptionInput.value.length > 500) {
        document.getElementById('descriptionError').textContent = 'Description cannot exceed 500 characters.';
        descriptionInput.classList.add('invalid');
        isValid = false;
      }

      const priceInput = document.getElementById('price');
      const priceValue = parseFloat(priceInput.value);
      if (isNaN(priceValue) || !priceInput.value.trim()) {
        document.getElementById('priceError').textContent = 'Price is required and must be a number.';
        priceInput.classList.add('invalid');
        isValid = false;
      } else if (priceValue <= 0) {
        document.getElementById('priceError').textContent = 'Price must be greater than zero.';
        priceInput.classList.add('invalid');
        isValid = false;
      }

      const stockInput = document.getElementById('stock');
      const stockValue = parseInt(stockInput.value, 10);
      if (isNaN(stockValue) || !stockInput.value.trim()) {
        document.getElementById('stockError').textContent = 'Stock quantity is required and must be a whole number.';
        stockInput.classList.add('invalid');
        isValid = false;
      } else if (stockValue < 0) {
        document.getElementById('stockError').textContent = 'Stock quantity cannot be negative.';
        stockInput.classList.add('invalid');
        isValid = false;
      }

      if (isValid) {
          document.getElementById('addProductBtn').textContent = 'Adding Product...';
          document.getElementById('addProductBtn').disabled = true;
          document.getElementById('loading').style.display = 'block';
      }

      return isValid;
    }
  </script>