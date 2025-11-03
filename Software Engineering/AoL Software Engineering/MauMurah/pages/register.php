<?php
$email = '';
$password = '';
$user_type = '';
$phone = '';
$full_name = '';
$shop_name = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password'] ?? '');
    $user_type = trim($_POST['user_type'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif (!str_ends_with($email, '@binus.ac.id')) {
        $errors[] = 'Email must end with @binus.ac.id.';
    }
    else {
        global $conn;

        $stmt_check_customer = $conn->prepare("SELECT COUNT(*) FROM Customers WHERE email = ?");
        $customer_count = 0;
        if ($stmt_check_customer) {
            $stmt_check_customer->bind_param("s", $email);
            $stmt_check_customer->execute();
            $stmt_check_customer->bind_result($customer_count);
            $stmt_check_customer->fetch();
            $stmt_check_customer->close();
        } else {
            $errors[] = "Database error checking customer email.";
        }

        $stmt_check_vendor = $conn->prepare("SELECT COUNT(*) FROM Vendors WHERE email = ?");
        $vendor_count = 0;
        if ($stmt_check_vendor) {
            $stmt_check_vendor->bind_param("s", $email);
            $stmt_check_vendor->execute();
            $stmt_check_vendor->bind_result($vendor_count);
            $stmt_check_vendor->fetch();
            $stmt_check_vendor->close();
        } else {
            $errors[] = "Database error checking vendor email.";
        }

        if ($customer_count > 0 || $vendor_count > 0) {
            $errors[] = "Email already registered.";
        }
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    if (!in_array($user_type, ['customer', 'vendor'])) {
        $errors[] = "Invalid user type selected.";
    }

    if ($user_type === 'customer') {
        $full_name = trim($_POST['full_name'] ?? '');
        if (empty($full_name)) {
            $errors[] = "Full Name is required for customers.";
        } elseif (strlen($full_name) < 3) {
            $errors[] = "Full Name must be at least 3 characters long.";
        }
        $full_name = htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8');
    } elseif ($user_type === 'vendor') {
        $shop_name = trim($_POST['shop_name'] ?? '');
        if (empty($shop_name)) {
            $errors[] = "Shop Name is required for vendors.";
        } elseif (strlen($shop_name) < 3) {
            $errors[] = "Shop Name must be at least 3 characters long.";
        }
        $shop_name = htmlspecialchars($shop_name, ENT_QUOTES, 'UTF-8');
    }

    if (empty($phone)) {
        $errors[] = "Phone Number is required.";
    } elseif (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        $errors[] = "Invalid phone number format. Must be 10-15 digits.";
    }
    $phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        if ($user_type === 'customer') {
            $stmt = $conn->prepare("INSERT INTO Customers (email, password_hash, full_name, phone_number) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $email, $password_hash, $full_name, $phone);
                if ($stmt->execute()) {
                    header("Location: index.php?action=login&registered=success");
                    exit();
                } else {
                    if ($conn->errno == 1062) {
                        $errors[] = "Email already registered (database conflict).";
                    } else {
                        $errors[] = "Registration error: " . $stmt->error;
                    }
                }
                $stmt->close();
            } else {
                $errors[] = "Error preparing customer statement: " . $conn->error;
            }
        } elseif ($user_type === 'vendor') {
            $stmt = $conn->prepare("INSERT INTO Vendors (email, password_hash, shop_name, phone_number) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $email, $password_hash, $shop_name, $phone);
                if ($stmt->execute()) {
                    header("Location: index.php?action=login&registered=success");
                    exit();
                } else {
                    if ($conn->errno == 1062) {
                        $errors[] = "Email already registered (database conflict).";
                    } else {
                        $errors[] = "Registration error: " . $stmt->error;
                    }
                }
                $stmt->close();
            } else {
                $errors[] = "Error preparing vendor statement: " . $conn->error;
            }
        }
    }
}
?>
<div class="container">
    <p class="prompt">Sudah punya akun? <a href="index.php?action=login" class="prompt-link">Log in</a></p>

    <?php if (!empty($errors)): ?>
        <div class="server-message error-message">
            <h3>Registration Errors:</h3>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" id="registerForm" onsubmit="return validateRegistrationForm()">
        <div class="input-group">
            <label for="email">Email <span class="required">*</span></label>
            <input
                name="email"
                type="email"
                id="email"
                required
                value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="@binus.ac.id"
                autocomplete="email"
            >
            <span id="emailError" class="message"></span>
        </div>

        <div class="input-group">
            <label for="password">Password <span class="required">*</span></label>
            <div class="password-toggle">
                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    placeholder="Create a strong password"
                    autocomplete="new-password"
                >
                <i class="toggle-password fa fa-eye" onclick="togglePassword('password')"></i>
            </div>
            <span id="passwordError" class="message"></span>
        </div>

        <div class="input-group">
            <label>Account Type</label>
            <div class="radio-group">
                <div class="radio-option" id="customer-option">
                    <input type="radio" name="user_type" value="customer" id="customer_type" <?php echo (!isset($user_type) || $user_type === '' || $user_type === 'customer') ? 'checked' : ''; ?>>
                    <label for="customer_type">👤 Customer</label>
                </div>
                <div class="radio-option" id="vendor-option">
                    <input type="radio" name="user_type" value="vendor" id="vendor_type" <?php echo (isset($user_type) && $user_type === 'vendor') ? 'checked' : ''; ?>>
                    <label for="vendor_type">🏪 Vendor</label>
                </div>
            </div>
        </div>

        <div id="customer_fields" class="input-group conditional-field">
            <label for="full_name_cust">Full Name <span class="required">*</span></label>
            <input
                name="full_name"
                type="text"
                id="full_name_cust"
                value="<?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Enter your full name"
                autocomplete="name"
            >
            <span id="fullNameError" class="message"></span>
        </div>

        <div id="vendor_fields" class="input-group conditional-field hidden">
            <label for="shop_name_vend">Shop Name <span class="required">*</span></label>
            <input
                name="shop_name"
                type="text"
                id="shop_name_vend"
                value="<?php echo htmlspecialchars($shop_name, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Enter your shop name"
                autocomplete="organization"
            >
            <span id="shopNameError" class="message"></span>
        </div>

        <div class="input-group">
            <label for="phone">Phone Number <span class="required">*</span></label>
            <input
                name="phone"
                type="text"
                id="phone"
                required value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Enter your phone number"
                autocomplete="tel"
            >
            <span id="phoneError" class="message"></span>
        </div>

        <button type="submit" id="registerBtn">REGISTER</button>
        <div class="loading" id="loading">
            Creating your account...
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const customerRadio = document.getElementById('customer_type');
        const vendorRadio = document.getElementById('vendor_type');
        const customerFields = document.getElementById('customer_fields');
        const vendorFields = document.getElementById('vendor_fields');
        const customerOption = document.getElementById('customer-option');
        const vendorOption = document.getElementById('vendor-option');

        function updateRadioStyles() {
            if (customerRadio.checked) {
                customerOption.classList.add('selected');
                vendorOption.classList.remove('selected');
            } else {
                vendorOption.classList.add('selected');
                customerOption.classList.remove('selected');
            }
        }

        function toggleFields() {
            if (customerRadio.checked) {
                customerFields.classList.remove('hidden');
                vendorFields.classList.add('hidden');
                document.getElementById('full_name_cust').setAttribute('required', 'required');
                document.getElementById('shop_name_vend').removeAttribute('required');
                document.getElementById('shop_name_vend').value = '';
            } else if (vendorRadio.checked) {
                customerFields.classList.add('hidden');
                vendorFields.classList.remove('hidden');
                document.getElementById('shop_name_vend').setAttribute('required', 'required');
                document.getElementById('full_name_cust').removeAttribute('required');
                document.getElementById('full_name_cust').value = '';
            }
            updateRadioStyles();
        }

        customerRadio.addEventListener('change', toggleFields);
        vendorRadio.addEventListener('change', toggleFields);

        customerOption.addEventListener('click', function() {
            customerRadio.checked = true;
            toggleFields();
        });

        vendorOption.addEventListener('click', function() {
            vendorRadio.checked = true;
            toggleFields();
        });

        toggleFields();
    });

    function togglePassword(id) {
        const passwordInput = document.getElementById(id);
        const toggleIcon = passwordInput.nextElementSibling;

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            if (toggleIcon) {
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            }
        } else {
            passwordInput.type = 'password';
            if (toggleIcon) {
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    }

    function validateRegistrationForm() {
        let isValid = true;
        document.querySelectorAll('.message').forEach(el => el.textContent = '');
        document.querySelectorAll('input').forEach(el => el.classList.remove('invalid'));

        const emailInput = document.getElementById('email');
        if (!emailInput.value.trim()) {
            document.getElementById('emailError').textContent = 'Email is required.';
            emailInput.classList.add('invalid');
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
            document.getElementById('emailError').textContent = 'Invalid email format.';
            emailInput.classList.add('invalid');
            isValid = false;
        } else if (!emailInput.value.trim().endsWith('@binus.ac.id')) {
            document.getElementById('emailError').textContent = 'Email must end with @binus.ac.id.';
            emailInput.classList.add('invalid');
            isValid = false;
        }

        const passwordInput = document.getElementById('password');
        if (!passwordInput.value.trim()) {
            document.getElementById('passwordError').textContent = 'Password is required.';
            passwordInput.classList.add('invalid');
            isValid = false;
        } else if (passwordInput.value.trim().length < 8) {
            document.getElementById('passwordError').textContent = 'Password must be at least 8 characters long.';
            passwordInput.classList.add('invalid');
            isValid = false;
        }

        const customerRadio = document.getElementById('customer_type');
        if (customerRadio.checked) {
            const fullNameInput = document.getElementById('full_name_cust');
            if (!fullNameInput.value.trim()) {
                document.getElementById('fullNameError').textContent = 'Full Name is required.';
                fullNameInput.classList.add('invalid');
                isValid = false;
            } else if (fullNameInput.value.trim().length < 3) {
                document.getElementById('fullNameError').textContent = 'Full Name must be at least 3 characters long.';
                fullNameInput.classList.add('invalid');
                isValid = false;
            }
        } else {
            const shopNameInput = document.getElementById('shop_name_vend');
            if (!shopNameInput.value.trim()) {
                document.getElementById('shopNameError').textContent = 'Shop Name is required.';
                shopNameInput.classList.add('invalid');
                isValid = false;
            } else if (shopNameInput.value.trim().length < 3) {
                document.getElementById('shopNameError').textContent = 'Shop Name must be at least 3 characters long.';
                shopNameInput.classList.add('invalid');
                isValid = false;
            }
        }

        const phoneInput = document.getElementById('phone');
        if (!phoneInput.value.trim()) {
            document.getElementById('phoneError').textContent = 'Phone Number is required.';
            phoneInput.classList.add('invalid');
            isValid = false;
        } else if (!/^[0-9]{10,15}$/.test(phoneInput.value.trim())) {
            document.getElementById('phoneError').textContent = 'Invalid phone number (10-15 digits only).';
            phoneInput.classList.add('invalid');
            isValid = false;
        }

        if (isValid) {
            const registerBtn = document.getElementById('registerBtn');
            registerBtn.textContent = 'Creating Account...';
            registerBtn.disabled = true;
            document.getElementById('loading').style.display = 'block';
        }

        return isValid;
    }
</script>
