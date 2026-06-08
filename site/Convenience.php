<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convenience</title>
    <style>
        .carousel-container {
            width: 600px;
            margin: 0 auto;
            position: relative;
        }
        .carousel-slide {
            display: none;
            text-align: center;
        }
        .carousel-slide.active {
            display: block;
        }
        .carousel-slide img {
            max-width: 100%;
            height: auto;
            max-height: 400px;
        }
        .carousel-btn {
            cursor: pointer;
            background: #333;
            color: white;
            border: none;
            padding: 10px 15px;
            margin: 10px;
            font-size: 16px;
        }
        .carousel-btn:hover {
            background: #555;
        }
        .indicators {
            text-align: center;
            margin-top: 10px;
        }
        .dot {
            cursor: pointer;
            height: 12px;
            width: 12px;
            margin: 0 4px;
            background-color: #bbb;
            display: inline-block;
            border-radius: 50%;
        }
        .dot.active {
            background-color: #333;
        }
        button {
            font-size: 1.5rem;
            padding: 8px 20px;
            margin: 0 10px;
            cursor: pointer;
            background: #e0e0e0;
            border: 1px solid #999;
            border-radius: 6px;
        }
        button:hover {
            background: #ccc;
        }
        .image-index {
            margin-top: 12px;
            font-size: 1rem;
        }
        body {
            background-color: white;
            color: black
        }
        @media (prefers-color-scheme: dark) {
            body {
                background-color: #121212;
                color: white 
            }
        }
        body {
            margin: 0;
            padding: 0;
        }
        .full-width-text {
            width: 100%;
            background: #f0f0f0;
            padding: 20px;
            box-sizing: border-box;
        }
        .full-center {
            width: 100%;
            background: #f0f0f0;
            padding: 20px;
            box-sizing: border-box;
            text-align: center;
        }
        .big-rounded-btn {
            background-color: #667eea;
            color: white;
            border: none;
            padding: 16px 32px;
            font-size: 18px;
            border-radius: 50px;
            cursor: pointer;
            transition: 0.3s;
            font-family: 'Segoe Script', cursive;
        }
        .big-rounded-btn:hover {
            background-color: #5a67d8;
            transform: scale(1.02);
        }
        body {
            font-family: 'Cambria', cursive;
        }
        .user-badge {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 14px;
            z-index: 1000;
        }
        .user-badge a {
            color: white;
            margin-left: 10px;
        }
        
        /* Стили для бегущей строки */
        .marquee-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            overflow: hidden;
            white-space: nowrap;
            padding: 15px 0;
            position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .marquee-content {
            display: inline-block;
            animation: marquee 20s linear infinite;
            font-size: 28px;
            font-weight: bold;
            font-family: 'Segoe Script', cursive;
            letter-spacing: 5px;
        }
        
        .marquee-content span {
            display: inline-block;
            margin: 0 30px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        /* Разные цвета для букв */
        .marquee-content span:nth-child(1) { color: #ff6b6b; }
        .marquee-content span:nth-child(2) { color: #feca57; }
        .marquee-content span:nth-child(3) { color: #48dbfb; }
        .marquee-content span:nth-child(4) { color: #1dd1a1; }
        .marquee-content span:nth-child(5) { color: #ff9ff3; }
        .marquee-content span:nth-child(6) { color: #feca57; }
        .marquee-content span:nth-child(7) { color: #ff6b6b; }
        .marquee-content span:nth-child(8) { color: #48dbfb; }
        .marquee-content span:nth-child(9) { color: #1dd1a1; }
        .marquee-content span:nth-child(10) { color: #ff9ff3; }
        .marquee-content span:nth-child(11) { color: #feca57; }
        .marquee-content span:nth-child(12) { color: #ff6b6b; }
        
        @keyframes marquee {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        
        /* Вариант с паузой при наведении */
        .marquee-container:hover .marquee-content {
            animation-play-state: paused;
        }
        
        /* Для мобильных устройств */
        @media (max-width: 768px) {
            .marquee-content {
                font-size: 20px;
                animation-duration: 15s;
            }
        }
        
        @media (prefers-color-scheme: dark) {
            .full-width-text, .full-center {
                background: #1e1e1e !important;
            }
        }
    </style>
</head>
<body>
    <?php if($isLoggedIn): ?>
    <div class="user-badge">
        👤 <?php echo htmlspecialchars($userName); ?>
        <a href="logout.php">🚪 Выйти</a>
    </div>
    <?php endif; ?>
    
    <!-- БЕГУЩАЯ СТРОКА -->
    <div class="marquee-container">
        <div class="marquee-content">
            <span>C</span>
            <span>o</span>
            <span>n</span>
            <span>v</span>
            <span>e</span>
            <span>n</span>
            <span>i</span>
            <span>e</span>
            <span>n</span>
            <span>c</span>
            <span>e</span>
            <span>✨</span>
            <span>C</span>
            <span>o</span>
            <span>n</span>
            <span>v</span>
            <span>e</span>
            <span>n</span>
            <span>i</span>
            <span>e</span>
            <span>n</span>
            <span>c</span>
            <span>e</span>
            <span>✨</span>
            <span>C</span>
            <span>o</span>
            <span>n</span>
            <span>v</span>
            <span>e</span>
            <span>n</span>
            <span>i</span>
            <span>e</span>
            <span>n</span>
            <span>c</span>
            <span>e</span>
            <span>✨</span>
        </div>
    </div>
    
    <p>
        <h1 class="full-center">Сайт Convenience предназначен для управления задачами и упрощения процессов ресторана</h1>
        <div class="full-width-text">
            <p>
                <ul>
                    <li>
                        Для кого: Сайт создан для всех членов команды: от рядового сотрудника до директора
                    </li>
                    <li>
                        Зачем: Сайт упращает работу менеджерам и помогает сотрудником получать всю необходимую информацию
                    </li>
                    <li>
                        Результат: Экономия времени и упрощение административных мометов
                    </li>
                </ul>
            </p>
        </div>
    </p>
    <div class="carousel-container">
        <div id="carouselSlides">
        </div>
        <div>
            <button class="carousel-btn" onclick="prevSlide()">◀ Назад</button>
            <button class="carousel-btn" onclick="nextSlide()">Вперед ▶</button>
        </div>
        <div id="indicators" class="indicators"></div>
    </div>
    <script>
        const images = [
            "one.jpg",
            "two.jpg",
            "tree.jpg"
        ];
        let currentIndex = 0;
        function renderCarousel() {
            const slidesContainer = document.getElementById("carouselSlides");
            const indicatorsContainer = document.getElementById("indicators");
            slidesContainer.innerHTML = "";
            indicatorsContainer.innerHTML = "";
            images.forEach((imgSrc, index) => {
                const slideDiv = document.createElement("div");
                slideDiv.className = "carousel-slide";
                if (index === currentIndex) slideDiv.classList.add("active");
                const img = document.createElement("img");
                img.src = imgSrc;
                img.alt = `Фото ${index + 1}`;
                img.onerror = function() {
                    this.style.display = "none";
                    this.insertAdjacentHTML('afterend', `<p style="color:red">Не удалось загрузить: ${imgSrc}</p>`);
                };
                slideDiv.appendChild(img);
                slidesContainer.appendChild(slideDiv);
                const dot = document.createElement("span");
                dot.className = "dot";
                if (index === currentIndex) dot.classList.add("active");
                dot.onclick = () => goToSlide(index);
                indicatorsContainer.appendChild(dot);
            });
        }
        function showSlide(index) {
            const slides = document.querySelectorAll(".carousel-slide");
            const dots = document.querySelectorAll(".dot");
            if (index < 0) index = slides.length - 1;
                if (index >= slides.length) index = 0;
                    slides.forEach((slide, i) => {
                    slide.classList.toggle("active", i === index); 
                });
            dots.forEach((dot, i) => {
                dot.classList.toggle("active", i === index);
            });
            currentIndex = index;
        }
        function nextSlide() {
            showSlide(currentIndex + 1);
        }
        function prevSlide() {
            showSlide(currentIndex - 1);
        }
        function goToSlide(index) {
            showSlide(index);
        }
        renderCarousel();
        document.addEventListener("keydown", function(e) {
            if (e.key === "ArrowLeft") {
                prevSlide();
            } else if (e.key === "ArrowRight") {
                nextSlide();
            }
        });
    </script>
    <div class="full-width-text">
        <ul>
            <li>
                PC версия Convenience уже прекрасно проявила себя в деле, помогала менеджерам с заказами и включала в себя систему уборки
            </li>
            <li>
                Приложением пользовался весь менеджерский состав, а также его высоко оценил териториальный управляющий
            </li>
        </ul>
    </div>
    <p class="full-width-text">
        После регистрации Вы получите доступ ко всем функциям приложения доступным для вашей должности
    </p>
    <div class="full-center">
        <?php if(!$isLoggedIn): ?>
            <a href="Registration.html">
                <button class="big-rounded-btn">Начать бесплатно</button>
            </a>
            <a href="Entrance.html">
                <button class="big-rounded-btn">Войти в аккаунт</button>
            </a>
        <?php else: ?>
            <a href="dashboard.php">
                <button class="big-rounded-btn">📱 Перейти в панель управления</button>
            </a>
        <?php endif; ?>
    </div>
    <hr>
    <footer>
        <p>
            © 2026 Pushk1n. Все права защищены
        </p>
        <p>
            Персональные данные, оставленные на данном сайте, используются исключительно для идентификации и не передаются третьим лицам.
        </p>
    </footer>
</body>
</html>