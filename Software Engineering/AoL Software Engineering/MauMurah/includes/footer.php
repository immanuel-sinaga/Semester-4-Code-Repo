<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Example</title>
    
    <style>
        :root {
            --border-radius: 12px;
            --accent-color: #FFC32B;
        }

        body {
            font-family: sans-serif;
            margin: 0;
        }
        .main-footer {

            color: white;
            padding: 3rem 2rem;
            margin-top: 4rem;
            text-align: center;
            border-radius: var(--border-radius);
        }

        .footer-content {
            padding: 2rem;
            text-align: center;
        }
        .footer-icons {
            margin-bottom: 1rem;
        }
        .footer-icon {
            height: 40px;
            margin: 0 10px;
        }
        .footer-content p {
            color: #555;
            font-weight: 500;
        }

    </style>
</head>
<body>

    <footer class="main-footer">
        <div class="page-container">
            <p>&copy; 2025 MauMurah. All rights reserved.</p>
            <p>Connecting students with affordable campus dining.</p>
            <div style="margin-top: 1rem;">
                <a href="mailto:support@maumurah.com" style="color: var(--accent-color); text-decoration: none;">Contact Us</a> |
                <a href="terms.html" style="color: var(--accent-color); text-decoration: none;">Terms of Service</a> |
                <a href="privacy.html" style="color: var(--accent-color); text-decoration: none;">Privacy Policy</a>
            </div>
        </div>
    </footer>
    
    <div class="footer-content">
        <div class="footer-icons">
            <img src="/ecommerce/public/images/re3.png" alt="Recycle Icon" class="footer-icon">
            <img src="/ecommerce/public/images/zerowaste.png" alt="Zero Waste Icon" class="footer-icon">
        </div>
        <p>BINUS @Anggrek</p>
    </div>

    <script>
        function togglePassword(passwordInputId) {
            const passwordInput = document.getElementById(passwordInputId);
            const toggleBtn = passwordInput.parentElement.querySelector('.password-toggle-btn');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = 'Hide';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = 'Show';
            }
        }
    </script>
</body>
</html>