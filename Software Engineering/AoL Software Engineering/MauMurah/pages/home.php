<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komponen Flash Sale</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4769B1;
            --primary-dark: #3a5694;
            --accent-color: #FFC32B;
            --accent-dark: #e6b23c;
            --text-dark: #1a1a1a;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
            --border-color: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--bg-light);
            font-weight: 400;
            padding: 40px 0;
        }
        
        .section-header {
            text-align: center;
            margin: 1rem 0 2rem;
            padding: 0 20px;
        }

        .section-title {
            font-size: 4vh;
            font-weight: 700;
            color: white; 
            margin-bottom: 0.1rem;
        }

        .section-subtitle {
            color: wheat;
            font-size: 2vh;
        }

        .flash-sale-wrapper {
             width: 100%;
        }
        
        .flash-sale-container {
            display: flex;
            overflow-x: scroll;
            padding: 0.3rem 2rem;
            gap: 1.5rem;
            scroll-snap-type: x mandatory;
            cursor: grab;
            user-select: none;
            -webkit-user-select: none;
            -ms-user-select: none;

            -webkit-overflow-scrolling: touch;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .flash-sale-container::-webkit-scrollbar {
            display: none;
        }

        .flash-sale-container.active {
            cursor: grabbing;
            cursor: -webkit-grabbing;
        }

        .flash-sale-card {
            flex: 0 0 300px; 
            background: var(--bg-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            scroll-snap-align: start;
        }

        .flash-sale-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .card-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .price-section {
            margin: 1rem 0;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.3rem;
        }

        .original-price {
            text-decoration: line-through;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .sale-price {
            color: #dc2626;
            font-weight: 700;
            font-size: 1.4rem;
        }

        .discount-badge {
            background: #dc2626;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            width: fit-content;
        }

        .vendor-name {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: block;
        }

        .add-to-cart-btn {
            background: var(--accent-color);
            color: var(--text-dark);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .add-to-cart-btn:hover {
            background: var(--accent-dark);
        }

    </style>
</head>
<body>

    <div class="section-header">
        <h1 class="section-title">✨ Flash Sale</h1>
        <p class="section-subtitle">Limited time offers you can't miss!</p>
    </div>

    <div class="flash-sale-wrapper">
        <div class="flash-sale-container">
            
            <div class="flash-sale-card">
                <img src="../public/images/Bakmie Effata.jpg" class="card-image" alt="Delicious Noodles">
                <div class="card-content">
                    <h4 class="card-title">Special Bakmi Combo</h4>
                    <div class="price-section">
                        <span class="original-price">Rp 50,000</span>
                        <span class="sale-price">Rp 30,000</span>
                        <span class="discount-badge">40% OFF</span>
                    </div>
                    <p class="vendor-name">🍜 Bakmi Effata</p>
                    <button class="add-to-cart-btn">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>

            <div class="flash-sale-card">
                <img src="../public/images/Student Meal.jpg" class="card-image" alt="Student Meal Deal">
                <div class="card-content">
                    <h4 class="card-title">Student Meal Deal</h4>
                    <div class="price-section">
                        <span class="original-price">Rp 35,000</span>
                        <span class="sale-price">Rp 25,000</span>
                        <span class="discount-badge">30% OFF</span>
                    </div>
                    <p class="vendor-name">🏫 Campus Cafe</p>
                    <button class="add-to-cart-btn">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>

            <div class="flash-sale-card">
                <img src="../public/images/Aqua Botol.jpg" class="card-image" alt="Minuman">
                <div class="card-content">
                    <h4 class="card-title">Aqua Botol 600 ml</h4>
                    <div class="price-section">
                        <span class="original-price">Rp 7,000</span>
                        <span class="sale-price">Rp 6,000</span>
                        <span class="discount-badge">20% OFF</span>
                    </div>
                    <p class="vendor-name">💧 Koperasi Kampus</p>
                    <button class="add-to-cart-btn">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>

            <div class="flash-sale-card">
                <img src="../public/images/Nasi Ayam Hainan.jpg" class="card-image" alt="Nasi Ayam Hainan">
                <div class="card-content">
                    <h4 class="card-title">Nasi Ayam Hainan</h4>
                    <div class="price-section">
                        <span class="original-price">Rp 25,000</span>
                        <span class="sale-price">Rp 15,000</span>
                        <span class="discount-badge">40% OFF</span>
                    </div>
                    <p class="vendor-name">🍚 Oriental Kitchen</p>
                    <button class="add-to-cart-btn">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>

            <div class="flash-sale-card">
                <img src="../public/images/Rasela Kitchen.jpg" class="card-image" alt="Rasela Kitchen">
                <div class="card-content">
                    <h4 class="card-title">Paket Ayam Woku</h4>
                    <div class="price-section">
                        <span class="original-price">Rp 30,000</span>
                        <span class="sale-price">Rp 20,000</span>
                        <span class="discount-badge">33% OFF</span>
                    </div>
                    <p class="vendor-name">🌶️ Rasela Kitchen</p>
                    <button class="add-to-cart-btn">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>

        </div>
    </div>


    <script>
        const slider = document.querySelector('.flash-sale-container');
        let isDown = false;
        let startX;
        let scrollLeft;

        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 1;
            slider.scrollLeft = scrollLeft - walk;
        });
    </script>

</body>
</html>