<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: Entrance.html');
    exit();
}
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];
$user_phone = $_SESSION['user_phone'];
$user_email = $_SESSION['user_email'] ?? '';
function getRoleName($role) {
    $roles = [
        'director' => 'Директор',
        'product' => 'Продукт менеджер',
        'place' => 'Фасилити',
        'junior' => 'Джуниор менеджер',
        'instructor' => 'Инструктор',
        'chk' => 'ЧК'
    ];
    return $roles[$role] ?? $role;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления - Convenience</title>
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
            .full-width-text, .full-center {
                background: #1e1e1e !important;
            }
            .user-card {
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
        .user-info span {
            font-weight: bold;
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
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
        }
        .welcome-card h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .role-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 14px;
            margin-top: 10px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #f0f0f0;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s;
        }
        @media (prefers-color-scheme: dark) {
            .stat-card {
                background: #2d2d2d;
            }
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            margin-top: 10px;
            color: #666;
        }
        .full-width-text {
            width: 100%;
            background: #f0f0f0;
            padding: 20px;
            box-sizing: border-box;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .full-center {
            text-align: center;
            padding: 20px;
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
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }
        .big-rounded-btn:hover {
            background-color: #5a67d8;
            transform: scale(1.02);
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
        .stats-grid a {
    text-decoration: none;
    color: inherit;
    display: block;
}

.stats-grid a .stat-card {
    cursor: pointer;
}

.stats-grid a .stat-card:hover {
    transform: translateY(-5px);
}
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">❤️ Convenience</div>
        <div class="user-info">
            👤 <span><?php echo htmlspecialchars($user_name); ?></span>
            <form method="POST" action="logout.php" style="display: inline;">
                <button type="submit" class="logout-btn">Выйти</button>
            </form>
        </div>
    </div>
    <div class="container">
        <div class="welcome-card">
            <h1>Добро пожаловать, <?php echo htmlspecialchars(explode(' ', $user_name)[0]); ?>!</h1>
            <p>Рады видеть вас в системе Convenience</p>
            <div class="role-badge">🎯 Ваша роль: <?php echo getRoleName($user_role); ?></div>
        </div>
        <div class="stats-grid">
    <a href="tasks.php" style="text-decoration: none; color: inherit; display: block;">
        <div class="stat-card">
            <div class="stat-number">📋</div>
            <div class="stat-label">Таблица расхода</div>
            <div class="stat-number" style="font-size: 28px;"></div>
        </div>
    </a>
    <div class="stat-card">
        <div class="stat-number">✅</div>
        <div class="stat-label">Выполнено за месяц</div>
        <div class="stat-number" style="font-size: 28px;">0</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">⏰</div>
        <div class="stat-label">Следующая задача</div>
        <div class="stat-number" style="font-size: 18px;">Нет задач</div>
    </div>
</div>
        <div class="full-width-text">
            <h2>📌 Ваши возможности</h2>
            <ul>
                <li>Управление задачами и проектами</li>
                <li>Просмотр отчетов и аналитики</li>
                <li>Коммуникация с командой</li>
                <li>Доступ к документации и инструкциям</li>
            </ul>
        </div>
        <div class="full-center">
            <a href="Convenience.php">
                <button class="big-rounded-btn">🏠 На главную</button>
            </a>
            <?php if ($user_role === 'admin'): ?>
    <a href="admin_panel.php">
        <button class="big-rounded-btn" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">👑 Админ-панель</button>
    </a>
<?php endif; ?>
        </div>
    </div>
    <footer>
        <p>© 2026 Pushk1n. Все права защищены</p>
        <p>Вы вошли как <?php echo htmlspecialchars($user_name); ?></p>
    </footer>
</body>
</html>