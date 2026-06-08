<?php
// friday_calculator.php - Калькулятор заказа на Пятницу (расчет на Вс и Пн)

session_start();

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: Entrance.html');
    exit();
}

$user_name = $_SESSION['user_name'];

// Константы для воскресенья
$sundayExpense = [
    'OR' => 15,
    'F' => 16,
    'Z' => 8,
    'STOR' => 30,
    'STHS' => 11,
    'BTS' => 15,
    'HW' => 44
];

// ПД для воскресенья
$sundayPd = [
    'OR' => 3,
    'F' => 4,
    'Z' => 3,
    'STOR' => 7,
    'STHS' => 3,
    'BTS' => 4,
    'HW' => 10
];

// Константы для понедельника
$mondayExpense = [
    'OR' => 6,
    'F' => 8,
    'Z' => 5,
    'STOR' => 14,
    'STHS' => 6,
    'BTS' => 8,
    'HW' => 19
];

// ПД для понедельника
$mondayPd = [
    'OR' => 2,
    'F' => 4,
    'Z' => 2,
    'STOR' => 5,
    'STHS' => 3,
    'BTS' => 3,
    'HW' => 6
];

$products = ['OR', 'F', 'Z', 'STOR', 'STHS', 'BTS', 'HW'];

$results = [];

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($products as $product) {
        $have = floatval(str_replace(',', '.', $_POST[$product]['have'] ?? 0));
        $willArrive = floatval(str_replace(',', '.', $_POST[$product]['will_arrive'] ?? 0));
        
        $sunExp = $sundayExpense[$product];
        $sunPd = $sundayPd[$product];
        $monExp = $mondayExpense[$product];
        $monPd = $mondayPd[$product];
        
        // 1. Заказ на воскресенье = Расход(Вс) - (Есть + Приедет) + ПД(Вс)
        $sundayOrder = $sunExp - ($have + $willArrive) + $sunPd;
        
        // Округляем до 0.5 вверх, но не меньше 0
        $sundayOrder = ceil($sundayOrder * 2) / 2;
        if ($sundayOrder < 0) $sundayOrder = 0;
        
        // 2. Заказ на понедельник = Расход(Пн) + ПД(Пн) - (0.5 * Заказ на воскресенье)
        $mondayOrder = $monExp + $monPd - (0.5 * $sundayOrder);
        
        // Округляем до 0.5 вверх, но не меньше 0
        $mondayOrder = ceil($mondayOrder * 2) / 2;
        if ($mondayOrder < 0) $mondayOrder = 0;
        
        $results[$product] = [
            'have' => $have,
            'will_arrive' => $willArrive,
            'sunExp' => $sunExp,
            'sunPd' => $sunPd,
            'monExp' => $monExp,
            'monPd' => $monPd,
            'sundayOrder' => $sundayOrder,
            'mondayOrder' => $mondayOrder
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор заказа - Пятница (Вс + Пн)</title>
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
            font-size: 18px;
            font-weight: bold;
            font-family: monospace;
        }
        
        .calculator-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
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
            font-size: 32px;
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
            padding: 12px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        
        @media (prefers-color-scheme: dark) {
            .constants-info {
                background: #3d3d3d;
            }
        }
        
        .constants-info p {
            margin: 6px 0;
        }
        
        .constants-info .sun {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .constants-info .mon {
            color: #3498db;
            font-weight: bold;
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
            grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
            gap: 25px;
        }
        
        .result-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 25px;
            color: white;
            transition: 0.3s;
        }
        
        .result-card:hover {
            transform: scale(1.02);
        }
        
        .result-product {
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(255,255,255,0.3);
        }
        
        .sunday-result {
            background: rgba(231, 76, 60, 0.35);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .monday-result {
            background: rgba(52, 152, 219, 0.35);
            border-radius: 15px;
            padding: 15px;
            text-align: center;
        }
        
        .result-day {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        
        .result-value {
            font-size: 38px;
            font-weight: bold;
        }
        
        .result-details {
            margin-top: 10px;
            font-size: 11px;
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 8px;
            line-height: 1.4;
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
        <div class="logo">📊 Convenience - Калькулятор (Пятница)</div>
        <div class="user-info">
            👤 <span><?php echo htmlspecialchars($user_name); ?></span>
            <form method="POST" action="logout.php" style="display: inline;">
                <button type="submit" class="logout-btn">Выйти</button>
            </form>
        </div>
    </div>
    
    <div class="container">
        <a href="tasks.php?day=friday" class="back-btn">← Вернуться к выбору дня</a>
        
        <h1>📦 Калькулятор заказа</h1>
        <div class="subtitle">Расчет заказа на ВОСКРЕСЕНЬЕ и ПОНЕДЕЛЬНИК</div>
        
        <div class="formula-banner">
            <p>📐 ФОРМУЛЫ РАСЧЕТА:</p>
            <p class="formula">🌞 Заказ на ВОСКРЕСЕНЬЕ = Расход(Вс) - (Есть + Приедет) + Запас на день поставки</p>
            <p class="formula">🌙 Заказ на ПОНЕДЕЛЬНИК = Расход(Пн) + Запас на день поставки - (0.5 × Заказ на Вс)</p>
        </div>
        
        <form method="POST">
            <div class="calculator-grid">
                <?php foreach ($products as $product): ?>
                    <div class="calculator-card">
                        <div class="product-title"><?php echo $product; ?></div>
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
            
            <button type="submit" class="calculate-btn">🔢 РАССЧИТАТЬ ЗАКАЗ</button>
        </form>
        
        <?php if (!empty($results)): ?>
            <div class="results-section">
                <div class="results-title">📋 РЕЗУЛЬТАТЫ РАСЧЕТА</div>
                <div class="results-grid">
                    <?php foreach ($results as $product => $data): ?>
                        <div class="result-card">
                            <div class="result-product"><?php echo $product; ?></div>
                            
                            <div class="sunday-result">
                                <div class="result-day">🌞 ВОСКРЕСЕНЬЕ</div>
                                <div class="result-value"><?php echo $data['sundayOrder']; ?></div>
                                <div class="result-details">
                                    📦 Есть: <?php echo $data['have']; ?> | 
                                    🚚 Приедет: <?php echo $data['will_arrive']; ?> | 
                                    📊 Расход: <?php echo $data['sunExp']; ?> | 
                                </div>
                            </div>
                            
                            <div class="monday-result">
                                <div class="result-day">🌙 ПОНЕДЕЛЬНИК</div>
                                <div class="result-value"><?php echo $data['mondayOrder']; ?></div>
                                <div class="result-details">
                                    📊 Расход: <?php echo $data['monExp']; ?> | 
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <footer>
        <p>© 2026 Pushk1n. Все права защищены</p>
        <p>Система расчета заказов Convenience</p>
    </footer>
</body>
</html>