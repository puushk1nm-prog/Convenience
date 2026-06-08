<?php
// monday_calculator.php - Калькулятор заказа на понедельник

session_start();

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: Entrance.html');
    exit();
}

$user_name = $_SESSION['user_name'];

// Константы для продуктов (OR, F, Z, STOR, STHS, BTS, HW)
$constants = [
    'OR' => ['expense' => 20, 'pd' => 0],
    'F' => ['expense' => 22, 'pd' => 0],
    'Z' => ['expense' => 11, 'pd' => 0],
    'STOR' => ['expense' => 42, 'pd' => 0],
    'STHS' => ['expense' => 14, 'pd' => 0],
    'BTS' => ['expense' => 20, 'pd' => 0],
    'HW' => ['expense' => 62, 'pd' => 0]
];

// Константы для продуктов (Салат, КС, Томаты, Лук)
$constantsSimple = [
    'Салат' => ['expense' => 24],
    'КС' => ['expense' => 3],
    'Томаты' => ['expense' => 23],
    'Лук' => ['expense' => 4]
];

$products = ['OR', 'F', 'Z', 'STOR', 'STHS', 'BTS', 'HW'];
$simpleProducts = ['Салат', 'КС', 'Томаты', 'Лук'];

$results = [];
$simpleResults = [];

// Обработка формы для основных продуктов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($products as $product) {
        $have = floatval(str_replace(',', '.', $_POST[$product]['have'] ?? 0));
        $willArrive = floatval(str_replace(',', '.', $_POST[$product]['will_arrive'] ?? 0));
        
        $expense = $constants[$product]['expense'];
        $pd = $constants[$product]['pd'];
        
        // Формула: Расход - (Приедет + Есть) + ПД + 1
        $order = $expense - ($willArrive + $have) + $pd + 1;
        
        // Округляем до 0.5 вверх
        $order = ceil($order * 2) / 2;
        
        // Не может быть меньше 0
        if ($order < 0) $order = 0;
        
        $results[$product] = [
            'have' => $have,
            'will_arrive' => $willArrive,
            'order' => $order
        ];
    }
    
    // Обработка формы для простых продуктов (Салат, КС, Томаты, Лук)
    foreach ($simpleProducts as $product) {
        $have = floatval(str_replace(',', '.', $_POST[$product]['have'] ?? 0));
        $expense = $constantsSimple[$product]['expense'];
        
        // Новая формула: Расход - Есть на складе
        $order = $expense - $have;
        
        // Округляем до 0.5 вверх
        $order = ceil($order * 2) / 2;
        
        // Не может быть меньше 0
        if ($order < 0) $order = 0;
        
        $simpleResults[$product] = [
            'have' => $have,
            'expense' => $expense,
            'order' => $order
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор заказа - Понедельник</title>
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
            .calculator-card {
                background: #2d2d2d !important;
            }
            .result-card {
                background: #1e1e1e !important;
            }
            input, select {
                background: #3d3d3d !important;
                color: white !important;
                border-color: #555 !important;
            }
            .section-title {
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
            max-width: 1400px;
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
        
        h1 {
            font-size: 32px;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
        }
        
        .formula-banner {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 30px;
            text-align: center;
            color: white;
        }
        
        .formula-banner p {
            font-size: 16px;
            margin: 5px 0;
        }
        
        .formula-banner .formula {
            font-size: 20px;
            font-weight: bold;
            font-family: monospace;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: bold;
            margin: 40px 0 20px 0;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 15px;
            text-align: center;
            color: #667eea;
        }
        
        .calculator-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .calculator-card {
            background: #f9f9f9;
            border-radius: 20px;
            padding: 25px;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .calculator-card:hover {
            transform: translateY(-5px);
        }
        
        .product-title {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        
        .constants-info {
            background: #e8e8e8;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        @media (prefers-color-scheme: dark) {
            .constants-info {
                background: #3d3d3d;
            }
        }
        
        .constants-info p {
            margin: 5px 0;
        }
        
        .input-group {
            margin-bottom: 15px;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            font-family: inherit;
            transition: 0.3s;
        }
        
        .input-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .calculate-btn {
            display: block;
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 50px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
            font-family: 'Segoe Script', cursive;
            margin-top: 20px;
        }
        
        .calculate-btn:hover {
            transform: scale(1.02);
            opacity: 0.9;
        }
        
        .results-section {
            margin-top: 40px;
            border-top: 3px solid #667eea;
            padding-top: 40px;
        }
        
        .results-title {
            font-size: 28px;
            text-align: center;
            margin-bottom: 30px;
            color: #667eea;
        }
        
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .result-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            color: white;
            transition: 0.3s;
        }
        
        .result-card:hover {
            transform: scale(1.05);
        }
        
        .result-product {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .result-value {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .result-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .result-details {
            margin-top: 15px;
            font-size: 12px;
            border-top: 1px solid rgba(255,255,255,0.3);
            padding-top: 10px;
        }
        
        .simple-result-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
        }
        
        @media (max-width: 768px) {
            .calculator-grid {
                grid-template-columns: 1fr;
            }
            .results-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">📊 Convenience - Калькулятор</div>
        <div class="user-info">
            👤 <span><?php echo htmlspecialchars($user_name); ?></span>
            <form method="POST" action="logout.php" style="display: inline;">
                <button type="submit" class="logout-btn">Выйти</button>
            </form>
        </div>
    </div>
    
    <div class="container">
        <a href="tasks.php?day=monday" class="back-btn">← Вернуться к выбору дня</a>
        
        <h1>📦 Калькулятор заказа</h1>
        <div class="subtitle">Расчет необходимого заказа на ЧЕТВЕРГ</div>
        
        <div class="formula-banner">
            <p>📐 ФОРМУЛА РАСЧЕТА (для OR, F, Z, STOR, STHS, BTS, HW):</p>
            <p class="formula">Заказ = Расход - (Приедет + Есть) + Запас на день поставки</p>
            <hr style="margin: 10px 0; opacity: 0.3;">
            <p>📐 ФОРМУЛА РАСЧЕТА (для Салат, КС, Томаты, Лук):</p>
            <p class="formula">Заказ = Расход - Есть</p>
        </div>
        
        <form method="POST">
            <!-- Секция 1: OR, F, Z, STOR, STHS, BTS, HW -->
            <div class="section-title">🔷 Северная</div>
            <div class="calculator-grid">
                <?php foreach ($products as $product): ?>
                    <div class="calculator-card">
                        <div class="product-title"><?php echo $product; ?></div>
                        <div class="constants-info">
                        </div>
                        <div class="input-group">
                            <label>📦 Есть на складе:</label>
                            <input type="number" step="0.5" name="<?php echo $product; ?>[have]" 
                                   value="<?php echo isset($results[$product]) ? $results[$product]['have'] : ''; ?>"
                                   placeholder="Введите количество">
                        </div>
                        <div class="input-group">
                            <label>🚚 Приедет:</label>
                            <input type="number" step="0.5" name="<?php echo $product; ?>[will_arrive]" 
                                   value="<?php echo isset($results[$product]) ? $results[$product]['will_arrive'] : ''; ?>"
                                   placeholder="Введите количество">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Секция 2: Салат, КС, Томаты, Лук -->
            <div class="section-title">🥗 ГринСалат</div>
            <div class="calculator-grid">
                <?php foreach ($simpleProducts as $product): ?>
                    <div class="calculator-card">
                        <div class="product-title"><?php echo $product; ?></div>
                        <div class="constants-info">
                        </div>
                        <div class="input-group">
                            <label>📦 Есть на складе:</label>
                            <input type="number" step="0.5" name="<?php echo $product; ?>[have]" 
                                   value="<?php echo isset($simpleResults[$product]) ? $simpleResults[$product]['have'] : ''; ?>"
                                   placeholder="Введите количество">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <button type="submit" class="calculate-btn">🔢 РАССЧИТАТЬ ЗАКАЗ</button>
        </form>
        
        <?php if (!empty($results) || !empty($simpleResults)): ?>
            <div class="results-section">
                <div class="results-title">📋 РЕЗУЛЬТАТЫ РАСЧЕТА</div>
                
                <!-- Результаты для основных продуктов -->
                <?php if (!empty($results)): ?>
                    <div class="section-title" style="margin-top: 0;">🔷 Северная</div>
                    <div class="results-grid">
                        <?php foreach ($results as $product => $data): ?>
                            <div class="result-card">
                                <div class="result-product"><?php echo $product; ?></div>
                                <div class="result-value"><?php echo $data['order']; ?></div>
                                <div class="result-label">НУЖНО ЗАКАЗАТЬ</div>
                                <div class="result-details">
                                    📦 Есть: <?php echo $data['have']; ?><br>
                                    🚚 Приедет: <?php echo $data['will_arrive']; ?><br>
                                    📊 Расход: <?php echo $constants[$product]['expense']; ?><br>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Результаты для простых продуктов -->
                <?php if (!empty($simpleResults)): ?>
                    <div class="section-title">🥗 ГринСалат</div>
                    <div class="results-grid">
                        <?php foreach ($simpleResults as $product => $data): ?>
                            <div class="result-card simple-result-card">
                                <div class="result-product"><?php echo $product; ?></div>
                                <div class="result-value"><?php echo $data['order']; ?></div>
                                <div class="result-label">НУЖНО ЗАКАЗАТЬ</div>
                                <div class="result-details">
                                    📦 Есть: <?php echo $data['have']; ?><br>
                                    📊 Расход: <?php echo $data['expense']; ?><br>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <footer>
        <p>© 2026 Pushk1n. Все права защищены</p>
        <p>Система расчета заказов Convenience</p>
    </footer>
</body>
</html>