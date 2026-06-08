<?php
// tasks.php - Страница дней недели с калькулятором

session_start();

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: Entrance.html');
    exit();
}

$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];

$weekDays = [
    'monday' => 'Понедельник',
    'tuesday' => 'Вторник',
    'wednesday' => 'Среда',
    'thursday' => 'Четверг',
    'friday' => 'Пятница',
    'saturday' => 'Суббота',
    'sunday' => 'Воскресенье'
];

$selectedDay = isset($_GET['day']) ? $_GET['day'] : 'monday';
if (!isset($weekDays[$selectedDay])) {
    $selectedDay = 'monday';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор заказов - Convenience</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Cambria', cursive;
            background-color: white;
            color: black;
        }
        
        @media (prefers-color-scheme: dark) {
            body {
                background-color: #121212;
                color: white;
            }
            .week-btn {
                background: #2d2d2d !important;
                color: white !important;
            }
            .week-btn:hover {
                background: #667eea !important;
            }
            .week-btn.active {
                background: #667eea !important;
            }
            .day-card {
                background: #2d2d2d !important;
            }
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: white;
        }
        
        .user-info {
            background: rgba(255,255,255,0.2);
            padding: 10px 20px;
            border-radius: 50px;
            color: white;
            font-size: 16px;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.3);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 50px;
            cursor: pointer;
            margin-left: 15px;
            font-size: 14px;
            transition: 0.3s;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.5);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .back-btn {
            display: inline-block;
            background: #667eea;
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 50px;
            margin-bottom: 30px;
            transition: 0.3s;
        }
        
        .back-btn:hover {
            background: #5a67d8;
            transform: translateX(-5px);
        }
        
        .week-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 40px;
            justify-content: center;
        }
        
        .week-btn {
            background: #f0f0f0;
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 16px;
            font-family: 'Segoe Script', cursive;
            cursor: pointer;
            transition: 0.3s;
            color: #333;
        }
        
        .week-btn:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
        }
        
        .week-btn.active {
            background: #667eea;
            color: white;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .day-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 30px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            transition: 0.3s;
        }
        
        .day-card:hover {
            transform: scale(1.02);
        }
        
        .day-name {
            font-size: 48px;
            font-weight: bold;
            color: white;
            margin-bottom: 20px;
        }
        
        .day-icon {
            font-size: 80px;
            margin-bottom: 30px;
        }
        
        .calculator-btn {
            background: white;
            color: #667eea;
            border: none;
            padding: 16px 40px;
            font-size: 20px;
            border-radius: 50px;
            cursor: pointer;
            transition: 0.3s;
            font-family: 'Segoe Script', cursive;
            font-weight: bold;
            margin-top: 20px;
        }
        
        .calculator-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .info-text {
            margin-top: 40px;
            text-align: center;
            color: #666;
        }
        
        footer {
            text-align: center;
            padding: 30px;
            background: #f0f0f0;
            margin-top: 40px;
        }
        
        @media (prefers-color-scheme: dark) {
            footer {
                background: #1e1e1e;
            }
            .info-text {
                color: #aaa;
            }
        }
        
        h1 {
            font-size: 32px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">📊 Convenience - Калькулятор заказов</div>
        <div class="user-info">
            👤 <span><?php echo htmlspecialchars($user_name); ?></span>
            <form method="POST" action="logout.php" style="display: inline;">
                <button type="submit" class="logout-btn">Выйти</button>
            </form>
        </div>
    </div>
    
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Вернуться в панель</a>
        
        <h1>🧮 Калькулятор заказов</h1>
        <div class="subtitle">Выберите день недели для расчета заказа</div>
        
        <div class="week-buttons">
            <?php foreach ($weekDays as $key => $name): ?>
                <button class="week-btn <?php echo $selectedDay === $key ? 'active' : ''; ?>" 
                        onclick="window.location.href='?day=<?php echo $key; ?>'">
                    <?php echo $name; ?>
                </button>
            <?php endforeach; ?>
        </div>
        
        <div class="day-card">
            <div class="day-icon">
                <?php
                    $icons = [
                        'monday' => '🌙',
                        'tuesday' => '🔥',
                        'wednesday' => '💧',
                        'thursday' => '⚡',
                        'friday' => '⭐',
                        'saturday' => '🎉',
                        'sunday' => '☀️'
                    ];
                    echo $icons[$selectedDay];
                ?>
            </div>
            <div class="day-name"><?php echo $weekDays[$selectedDay]; ?></div>
            
            <?php if ($selectedDay === 'monday'): ?>
                <a href="monday_calculator.php">
                    <button class="calculator-btn">📦 Рассчитать заказ на Понедельник</button>
                </a>
                <?php elseif ($selectedDay === 'tuesday'): ?>
                <a href="tuesday_calculator.php">
                    <button class="calculator-btn">📦 Рассчитать заказ на Вторник</button>
                </a>
                <?php elseif ($selectedDay === 'wednesday'): ?>
                <a href="wednesday_calculator.php">
                    <button class="calculator-btn">📦 Рассчитать заказ на Среду</button>
                </a>
                <?php elseif ($selectedDay === 'thursday'): ?>
                <a href="thursday_calculator.php">
                    <button class="calculator-btn">📦 Рассчитать заказ на Четверг</button>
                </a>
                <?php elseif ($selectedDay === 'friday'): ?>
                <a href="friday_calculator.php">
                    <button class="calculator-btn">📦 Рассчитать заказ на Пятницу</button>
                </a>
                <?php elseif ($selectedDay === 'saturday'): ?>
                <button class="calculator-btn"  >
                    🚧 В субботу нет заказов
                </button>
                <?php elseif ($selectedDay === 'sunday'): ?>
                <a href="sunday_calculator.php">
                    <button class="calculator-btn">📦 Рассчитать заказ на Воскресенье</button>
                </a>
            <?php else: ?>
                <button class="calculator-btn" onclick="alert('Калькулятор для <?php echo $weekDays[$selectedDay]; ?> будет доступен в следующем обновлении!')">
                    🚧 В разработке
                </button>
            <?php endif; ?>
        </div>
        
        <div class="info-text">
            💡 Подсказка: Калькулятор поможет рассчитать необходимое количество продуктов<br>
            на основе текущих остатков и запланированных поставок
        </div>
    </div>
    
    <footer>
        <p>© 2026 Pushk1n. Все права защищены</p>
        <p>Система расчета заказов Convenience</p>
    </footer>
</body>
</html>