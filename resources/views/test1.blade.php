<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURORA™ New Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }

        body {
            background-color: #e6f2ff; /* خلفية الصفحة */
        }

        /* --- قسم العنوان في الأعلى --- */
        .collection-header {
            padding: 60px 20px 20px 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .collection-header h1 {
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .collection-header p {
            margin-top: 10px;
            font-size: 16px;
            color: #555;
        }

        /* --- قسم المجموعة الرئيسي --- */
        .collection-section {
            padding: 0 20px 40px 20px;
        }

        .collection-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* --- حاوية الكرت الرئيسية (بدون خلفية أو شكل) --- */
        .product-card {
            display: flex;
            flex-direction: column; /* لترتيب الصورة فوق مربع المعلومات */
            cursor: pointer;
        }

        /* --- حاوية الصورة (الشكل المخصص هنا فقط) --- */
        .card-image-container {
            position: relative;
            width: 100%;
            aspect-ratio: 2 / 2.5;
            /* الشكل المخصص يتم تطبيقه هنا */
            clip-path: polygon(15px 0%, 100% 0%, 100% calc(100% - 15px), calc(100% - 15px) 100%, 0% 100%, 0% 15px);
            /* خلفية بيضاء خلف الصورة داخل الشكل المقصوص */
            background-color: #ffffff;
            overflow: hidden; /* لإخفاء أجزاء الصورة الزائدة عند التكبير */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-image-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .card-image-container img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        .img-secondary {
            opacity: 0;
        }
        
        .product-card:hover .img-primary {
            opacity: 0;
            transform: scale(1.1);
        }

        .product-card:hover .img-secondary {
            opacity: 1;
            transform: scale(1.1);
        }

        /* --- زر Quick View --- */
        .quick-view-btn {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            color: white;
            border: none;
            padding: 12px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transform: translateY(100%); 
            transition: transform 0.3s ease;
            z-index: 2;
        }

        .product-card:hover .quick-view-btn {
            transform: translateY(0);
        }

        /* --- مربع المعلومات (تحت الصورة، بدون شكل مخصص) --- */
        .product-info {
            padding: 15px 20px;
            text-align: left;
            background-color: #fff; /* خلفية بيضاء للمربع فقط */
        }

        .product-category {
            font-size: 12px;
            color: #888;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .product-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 15px;
            font-weight: 500;
        }
        
        /* --- الكرت الكبير (Hero) --- */
        .hero-product {
            grid-column: 1 / 3; /* يأخذ مسافة عمودين */
            aspect-ratio: 3 / 2;
            position: relative;
            cursor: pointer;
            /* نفس الشكل المخصص للتناسق */
            clip-path: polygon(15px 0%, 100% 0%, 100% calc(100% - 15px), calc(100% - 15px) 100%, 0% 100%, 0% 15px);
            background-color: #fff;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hero-product:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .hero-product img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .hero-product:hover img {
            transform: scale(1.05);
        }

        /* --- تصميم متجاوب مع الشاشات --- */
        @media (max-width: 1024px) {
            .collection-grid { grid-template-columns: repeat(3, 1fr); }
            .hero-product { grid-column: 1 / 2; aspect-ratio: 4 / 3; }
            .collection-header h1 { font-size: 36px; }
        }

        @media (max-width: 768px) {
            .collection-grid { grid-template-columns: repeat(2, 1fr); }
            .hero-product { grid-column: 1 / 3; aspect-ratio: 16 / 9; }
        }

        @media (max-width: 576px) {
            .collection-grid { grid-template-columns: 1fr; }
            .hero-product { grid-column: 1; aspect-ratio: 4 / 3; }
            .collection-header { padding: 40px 20px 20px 20px; }
            .collection-header h1 { font-size: 28px; }
        }
    </style>
</head>
<body>
    <section>

    <div class="collection-header">
        <h1>NEW COLLECTION</h1>
        <p>Explore the latest styles and trends for the season.</p>
    </div>

    <section class="collection-section">
        <div class="collection-grid">
            
            <div class="hero-product">
                <img src="https://picsum.photos/seed/aurora-hero-puffer/800/500.jpg" alt="Featured Puffer Jacket Model">
            </div>

            <div class="product-card">
                <div class="card-image-container">
                    <img class="img-primary" src="https://picsum.photos/seed/white-puffer-front/400/600.jpg" alt="White Puffer Jacket Front">
                    <img class="img-secondary" src="https://picsum.photos/seed/white-puffer-back/400/600.jpg" alt="White Puffer Jacket Back">
                    <button class="quick-view-btn">QUICK VIEW</button>
                </div>
                <div class="product-info">
                    <div class="product-category">head out</div>
                    <div class="product-name">Arctic White Puffer</div>
                    <div class="product-price">$1,999</div>
                </div>
            </div>
            
            <div class="product-card">
                <div class="card-image-container">
                    <img class="img-primary" src="https://picsum.photos/seed/lightgray-puffer-front/400/600.jpg" alt="Light Gray Puffer Jacket Front">
                    <img class="img-secondary" src="https://picsum.photos/seed/lightgray-puffer-back/400/600.jpg" alt="Light Gray Puffer Jacket Back">
                    <button class="quick-view-btn">QUICK VIEW</button>
                </div>
                <div class="product-info">
                    <div class="product-category">head out</div>
                    <div class="product-name">Cloud Gray Puffer</div>
                    <div class="product-price">$1,899</div>
                </div>
            </div>

            <div class="product-card">
                <div class="card-image-container">
                    <img class="img-primary" src="https://picsum.photos/seed/navyblue-puffer-front/400/600.jpg" alt="Navy Blue Puffer Jacket Front">
                    <img class="img-secondary" src="https://picsum.photos/seed/navyblue-puffer-back/400/600.jpg" alt="Navy Blue Puffer Jacket Back">
                    <button class="quick-view-btn">QUICK VIEW</button>
                </div>
                <div class="product-info">
                    <div class="product-category">head out</div>
                    <div class="product-name">Midnight Navy Puffer</div>
                    <div class="product-price">$1,999</div>
                </div>
            </div>

            <div class="product-card">
                <div class="card-image-container">
                    <img class="img-primary" src="https://picsum.photos/seed/black-puffer-front/400/600.jpg" alt="Black Puffer Jacket Front">
                    <img class="img-secondary" src="https://picsum.photos/seed/black-puffer-back/400/600.jpg" alt="Black Puffer Jacket Back">
                    <button class="quick-view-btn">QUICK VIEW</button>
                </div>
                <div class="product-info">
                    <div class="product-category">head out</div>
                    <div class="product-name">Obsidian Black Puffer</div>
                    <div class="product-price">$2,199</div>
                </div>
            </div>

            <div class="product-card">
                <div class="card-image-container">
                    <img class="img-primary" src="https://picsum.photos/seed/beige-puffer-front/400/600.jpg" alt="Beige Puffer Jacket Front">
                    <img class="img-secondary" src="https://picsum.photos/seed/beige-puffer-back/400/600.jpg" alt="Beige Puffer Jacket Back">
                    <button class="quick-view-btn">QUICK VIEW</button>
                </div>
                <div class="product-info">
                    <div class="product-category">head out</div>
                    <div class="product-name">Sand Beige Puffer</div>
                    <div class="product-price">$1,799</div>
                </div>
            </div>

        </div>
    </section>
</section>
</body>
</html>