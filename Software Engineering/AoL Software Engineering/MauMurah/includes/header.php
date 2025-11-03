<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Demo Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/ecommerce/public/css/style.css">
    <style>

        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            background: linear-gradient(90deg, #1E2C4B 0%, #4769B1 29.81%, rgba(115, 149, 219, 0.71) 79.33%, #FFFFFF 100%);
        }
        .rotated-element-container {
            width: 273px;
            height: 182px;
            position: absolute;
            top: 10px;
            left: -100px;
            transform: rotate(1deg);
            transform-origin: 0 0;
            z-index: -1;
        }
        .rotated-element-container img {
            width: 100%;
            height: 100%;
            display: block;
        }
        .rotated-element-container1 {
            width: 273px;
            height: 182px;
            position: absolute;
            bottom: 5px;
            right: 0px;
            transform: rotate(1deg);
            transform-origin: 0 0;
            z-index: -1;
        }
        .rotated-element-container1 img {
            width: 100%;
            height: 100%;
            display: block;
        }
        .header-text {
            margin-bottom: 10px;
        }
        .header-text img {
            max-width: 350px;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            width: 380px;
            max-width: 90%;
            text-align: center;
            margin-bottom: 30px;
            max-height: 80vh;
            overflow-y: auto;
        }
        @media (max-width: 768px) {
            .container {
                max-width: 100%;
                width: calc(100% - 40px);
                padding: 20px;
            }
        }
        .prompt {
            font-size: 1.3em;
            color: #555;
            margin-bottom: 25px;
            font-weight: bold;
        }
        .prompt-link {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        .prompt-link:hover {
            text-decoration: underline;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        .input-group .required {
            color: red;
        }
        .input-group input[type="email"],
        .input-group input[type="password"],
        .input-group input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1em;
        }
        .input-group input::placeholder {
            color: #aaa;
        }
        .input-group input.invalid {
            border-color: #e74c3c;
        }
        button[type="submit"] {
            background-color: #FFC32B;
            color: #ffffff;
            padding: 15px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.2em;
            font-weight: bold;
            width: 70%;
            transition: background-color 0.3s ease;
        }
        button[type="submit"]:hover {
            background-color: #e6b928;
        }
        .message {
            margin-top: 5px;
            font-weight: bold;
            color: red;
            display: block;
            text-align: left;
            font-size: 0.9em;
        }
        .footer-content {
            text-align: center;
            color: #fff;
            font-size: 0.9em;
            margin-top: 30px;
        }
        .footer-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 10px;
        }
        .footer-icon {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }
        .server-message {
            padding: 0.75rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid;
            text-align: left;
        }
        .server-message.error-message {
            background: #ffeaea;
            color: #e74c3c;
            border-color: #e74c3c;
        }
        .server-message.error-message ul {
            margin: 0.5rem 0 0 1.5rem;
            padding: 0;
            list-style-type: disc;
        }
        .server-message.success-message {
            background: #eafaf1;
            color: #27ae60;
            border-color: #27ae60;
        }
        .radio-group {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
            margin-bottom: 1rem;
        }
        .radio-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 5px;
            transition: all 0.3s ease;
            flex: 1;
        }
        .radio-option:hover {
            border-color: #667eea;
            background-color: #f8f9ff;
        }
        .radio-option.selected {
            border-color: #667eea;
            background-color: #667eea;
            color: white;
        }
        .radio-option input[type="radio"] {
            margin: 0;
        }
        .conditional-field {
            transition: opacity 0.3s ease, max-height 0.3s ease;
            overflow: hidden;
        }
        .conditional-field.hidden {
            max-height: 0;
            opacity: 0;
            margin: 0;
            padding: 0;
            border: none;
        }
        .loading {
            display: none;
            text-align: center;
            color: #666;
            margin-top: 1rem;
        }
        .forgot-password {
            text-align: right;
            margin-top: -10px;
            margin-bottom: 20px;
        }
        .forgot-password-link {
            color: #007bff;
            text-decoration: none;
            font-size: 0.9em;
        }
        .forgot-password-link:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .container {
                padding: 1.5rem;
            }
            .radio-group {
                flex-direction: column;
                gap: 0.5rem;
            }
        }

        .banner-slider {
            width: 150vh;
            max-width: 250vh;
            aspect-ratio: 1633 / 188;
            margin: 5px auto 0;
            margin-bottom: 6px;
            border-radius: var(--border-radius);
            overflow: hidden;
            position: relative;
        }

        .banner-track {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.7s ease-in-out;
        }

        .banner-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            flex-shrink: 0;
        }

        .banner-indicators {
            position: absolute;
            bottom: 1rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.5rem;
        }
        
        .indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .indicator.active {
            background: white;
        }
    </style>
</head>
<body>
    <div class="rotated-element-container">
        <img src="/ecommerce/public/images/vector1.svg" alt="Curved decorative element">
    </div>
    <div class="rotated-element-container1">
        <img src="/ecommerce/public/images/vector2.svg" alt="Curved decorative element">
    </div>
    <div class="header-text">
        <img src="/ecommerce/public/images/logo.png" alt="MauMurah!">
    </div>

    <div class="banner-slider">
        <div class="banner-track" id="bannerTrack">
            <img src="../public/images/banner1.png" class="banner-img" alt="Special Offers">
            <img src="../public/images/banner2.png" class="banner-img" alt="New Restaurants">
            <img src="../public/images/banner3.png" class="banner-img" alt="Student Discounts">
        </div>
        <div class="banner-indicators">
            <div class="indicator active" onclick="goToSlide(0)"></div>
            <div class="indicator" onclick="goToSlide(1)"></div>
            <div class="indicator" onclick="goToSlide(2)"></div>
        </div>
    </div>
    
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('dropdownContent');
            if(dropdown) {
                dropdown.classList.toggle('show');
            }
        }

        let currentSlide = 0;
        const slides = document.querySelectorAll('.banner-img');
        const indicators = document.querySelectorAll('.indicator');
        const totalSlides = slides.length;
        const bannerTrack = document.getElementById('bannerTrack');

        function goToSlide(index) {
            if (!bannerTrack || !slides.length) return;
            currentSlide = index;
            bannerTrack.style.transform = `translateX(-${currentSlide * 100}%)`;
            indicators.forEach((indicator, i) => {
                indicator.classList.toggle('active', i === currentSlide);
            });
        }

        function autoSlide() {
            if (!bannerTrack || !slides.length) return;
            currentSlide = (currentSlide + 1) % totalSlides;
            goToSlide(currentSlide);
        }

        if (totalSlides > 0) {
            setInterval(autoSlide, 5000);
        }
    </script>
</body>
</html>