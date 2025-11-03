<?php

$email = '';
$errors = [];
$success_message = '';

if (isset($_GET['registered']) && $_GET['registered'] === 'success') {
    $success_message = 'Registration successful! Please log in with your credentials.';
}

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = time();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['login_attempts'] >= 100 && (time() - $_SESSION['last_attempt_time']) < 1) {
        $errors[] = 'Too many failed login attempts. Please try again in 15 minutes.';
    } else {
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $password = trim($_POST['password'] ?? '');

        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format.';
        } elseif (!str_ends_with($email, '@binus.ac.id')) {
             $errors[] = 'Email must end with @binus.ac.id.';
        }

        if (empty($password)) {
            $errors[] = 'Password is required.';
        }

        if (empty($errors)) {
            $login_successful = false;
            global $conn;

            $stmt = $conn->prepare("SELECT customer_id, password_hash, full_name, created_at FROM Customers WHERE email = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->bind_result($id, $hash, $name, $created_at);

                if ($stmt->fetch() && password_verify($password, $hash)) {
                    $_SESSION['user_id'] = $id;
                    $_SESSION['user_type'] = 'customer';
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['login_time'] = time();
                    $_SESSION['login_attempts'] = 0;

                    $login_successful = true;
                    $stmt->close();
                    error_log("Customer login: $email at " . date('Y-m-d H:i:s'));
                    header("Location: ../pages/customer_portal.php");
                    exit();
                }
                $stmt->close();
            } else {
                 $errors[] = "Database error preparing customer statement.";
            }

            if (!$login_successful && empty($errors)) {
                $stmt = $conn->prepare("SELECT vendor_id, password_hash, shop_name, created_at FROM Vendors WHERE email = ? LIMIT 1");
                if ($stmt) {
                    $stmt->bind_param("s", $email);
                    $stmt->execute();
                    $stmt->bind_result($id, $hash, $name, $created_at);

                    if ($stmt->fetch() && password_verify($password, $hash)) {
                        $_SESSION['user_id'] = $id;
                        $_SESSION['user_type'] = 'vendor';
                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_email'] = $email;
                        $_SESSION['login_time'] = time();
                        $_SESSION['login_attempts'] = 0;

                        $login_successful = true;
                        $stmt->close();
                        error_log("Vendor login: $email at " . date('Y-m-d H:i:s'));
                        header("Location: ../pages/vendor_portal.php");
                        exit();
                    }
                    $stmt->close();
                } else {
                    $errors[] = "Database error preparing vendor statement.";
                }
            }

            if (!$login_successful && empty($errors)) {
                $_SESSION['login_attempts']++;
                $_SESSION['last_attempt_time'] = time();
                error_log("Failed login attempt: $email at " . date('Y-m-d H:i:s'));
                $errors[] = 'Invalid email or password. Please try again.';
                if ($_SESSION['login_attempts'] >= 3) {
                    $attempts_remaining = 5 - $_SESSION['login_attempts'];
                    $errors[0] .= ' (' . ($attempts_remaining > 0 ? $attempts_remaining . ' attempts remaining' : 'account locked') . ')';
                }
            }
        }
    }
}

if (isset($_SESSION['last_attempt_time']) && (time() - $_SESSION['last_attempt_time']) > 900) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = time();
}
?>
<div class="container">
    <p class="prompt">Belum punya akun? <a href="index.php?action=register" class="prompt-link">Register</a></p>

    <?php if (!empty($success_message)): ?>
        <div class="server-message success-message">
            <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="server-message error-message">
            <h3>Login Errors:</h3>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form id="loginForm" method="POST" onsubmit="return validateLoginForm()">
        <div class="input-group">
            <label for="email">Email <span class="required">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="@binus.ac.id"
                required
                value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                autocomplete="email"
            >
            <span id="emailError" class="message"></span>
        </div>
        <div class="input-group">
            <label for="password">Password <span class="required">*</span></label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Password"
                required
                autocomplete="current-password"
            >
            <span id="passwordError" class="message"></span>
        </div>
        <div class="forgot-password">
            <a href="index.php?action=forgot_password" class="forgot-password-link">Forgot password?</a>
        </div>
        <button
            type="submit"
            id="loginBtn"
            <?php echo ($_SESSION['login_attempts'] >= 5 && (time() - $_SESSION['last_attempt_time']) < 900) ? 'disabled' : ''; ?>
        >
            <?php
            if ($_SESSION['login_attempts'] >= 5 && (time() - $_SESSION['last_attempt_time']) < 900) {
                $remaining_time = 900 - (time() - $_SESSION['last_attempt_time']);
                echo 'Locked (' . ceil($remaining_time / 60) . ' min remaining)';
            } else {
                echo 'LOGIN';
            }
            ?>
        </button>
         <div class="loading" id="loading">
            Signing in...
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 5 && (time() - $_SESSION['last_attempt_time']) < 900): ?>
        setTimeout(function() {
            location.reload();
        }, <?php echo (900 - (time() - $_SESSION['last_attempt_time'])) * 1000; ?>);
        <?php endif; ?>

        const loginBtn = document.getElementById('loginBtn');
        window.addEventListener('beforeunload', function() {
            if (loginBtn.disabled && loginBtn.textContent.includes('Signing in')) {
                document.getElementById('password').value = '';
            }
        });
    });

    function validateLoginForm() {
        let isValid = true;
        document.getElementById('emailError').textContent = '';
        document.getElementById('passwordError').textContent = '';
        document.getElementById('email').classList.remove('invalid');
        document.getElementById('password').classList.remove('invalid');

        const emailInput = document.getElementById('email');
        const emailValue = emailInput.value.trim();
        if (!emailValue) {
            document.getElementById('emailError').textContent = 'Email is required.';
            emailInput.classList.add('invalid');
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
            document.getElementById('emailError').textContent = 'Invalid email format.';
            emailInput.classList.add('invalid');
            isValid = false;
        } else if (!emailValue.endsWith('@binus.ac.id')) {
            document.getElementById('emailError').textContent = 'Email must end with @binus.ac.id.';
            emailInput.classList.add('invalid');
            isValid = false;
        }

        const passwordInput = document.getElementById('password');
        if (!passwordInput.value.trim()) {
            document.getElementById('passwordError').textContent = 'Password is required.';
            passwordInput.classList.add('invalid');
            isValid = false;
        }

        if (isValid) {
            const loginBtn = document.getElementById('loginBtn');
            loginBtn.textContent = 'Signing in...';
            loginBtn.disabled = true;
            document.getElementById('loading').style.display = 'block';
        }

        return isValid;
    }
</script>