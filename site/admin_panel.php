<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: Entrance.html');
    exit();
}
require_once 'database.php';
$user_name = $_SESSION['user_name'];
$message = '';
$messageType = '';
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $userId = intval($_GET['delete']);
    if ($userId == $_SESSION['user_id']) {
        $message = "❌ Нельзя удалить самого себя!";
        $messageType = 'error';
    } else {
        $users = $db->getAllUsers();
        $updatedUsers = [];
        $deleted = false;
        foreach ($users as $user) {
            if ($user['id'] != $userId) {
                $updatedUsers[] = $user;
            } else {
                $deleted = true;
            }
        }
        
        if ($deleted) {
            // Перезаписываем файл без удаленного пользователя
            $data = json_decode(file_get_contents('users.json'), true);
            $data['users'] = $updatedUsers;
            file_put_contents('users.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = "✅ Пользователь успешно удален!";
            $messageType = 'success';
        } else {
            $message = "❌ Пользователь не найден!";
            $messageType = 'error';
        }
    }
}

// Обработка редактирования пользователя
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $userId = intval($_POST['user_id']);
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    
    $users = $db->getAllUsers();
    $updated = false;
    
    foreach ($users as $key => $user) {
        if ($user['id'] == $userId) {
            // Проверяем, не занят ли телефон/email другим пользователем
            $phoneTaken = false;
            $emailTaken = false;
            
            foreach ($users as $otherUser) {
                if ($otherUser['id'] != $userId) {
                    if ($otherUser['phone'] == $phone) $phoneTaken = true;
                    if ($otherUser['email'] == $email) $emailTaken = true;
                }
            }
            
            if ($phoneTaken) {
                $message = "❌ Номер телефона уже используется другим пользователем!";
                $messageType = 'error';
            } elseif ($emailTaken) {
                $message = "❌ Email уже используется другим пользователем!";
                $messageType = 'error';
            } else {
                $users[$key]['full_name'] = $full_name;
                $users[$key]['phone'] = $phone;
                $users[$key]['email'] = $email;
                $users[$key]['role'] = $role;
                
                $data = json_decode(file_get_contents('users.json'), true);
                $data['users'] = $users;
                file_put_contents('users.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                
                $message = "✅ Пользователь успешно обновлен!";
                $messageType = 'success';
                $updated = true;
            }
            break;
        }
    }
}

// Обработка добавления пользователя
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = trim($_POST['role']);
    $birth_date = trim($_POST['birth_date']);
    
    // Валидация
    $errors = [];
    
    if (empty($full_name) || strlen($full_name) < 5) {
        $errors[] = "ФИО слишком короткое";
    }
    if (empty($phone) || !preg_match('/^8[0-9]{10}$/', $phone)) {
        $errors[] = "Некорректный номер телефона";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный email";
    }
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Пароль должен быть не менее 6 символов";
    }
    if (empty($birth_date)) {
        $errors[] = "Дата рождения обязательна";
    }
    
    // Проверка на существование
    $userExists = $db->userExists($phone, $email);
    if ($userExists) {
        $errors[] = "Пользователь с таким телефоном или email уже существует";
    }
    
    if (!empty($errors)) {
        $message = "❌ " . implode(", ", $errors);
        $messageType = 'error';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $userData = [
            'full_name' => $full_name,
            'birth_date' => $birth_date,
            'phone' => $phone,
            'email' => $email,
            'password' => $hashed_password,
            'citizenship' => 'RU',
            'avatar' => null,
            'worked_before' => 'no',
            'role' => $role,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $userId = $db->insertUser($userData);
        
        if ($userId) {
            $message = "✅ Пользователь успешно добавлен!";
            $messageType = 'success';
        } else {
            $message = "❌ Ошибка при добавлении пользователя!";
            $messageType = 'error';
        }
    }
}

// Получаем всех пользователей
$users = $db->getAllUsers();

// Функция для получения названия роли
function getRoleName($role) {
    $roles = [
        'director' => '👑 Директор',
        'product' => '📦 Продукт менеджер',
        'place' => '🏢 Фасилити',
        'junior' => '👶 Джуниор менеджер',
        'instructor' => '📚 Инструктор',
        'chk' => '✓ ЧК'
    ];
    return $roles[$role] ?? $role;
}

// Переменная для редактирования
$editUser = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    foreach ($users as $user) {
        if ($user['id'] == $_GET['edit']) {
            $editUser = $user;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Convenience</title>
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
            .admin-card, .user-table, .modal-content {
                background: #2d2d2d !important;
            }
            .modal-content input, .modal-content select {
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
        
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            color: white;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
        }
        
        .stat-label {
            margin-top: 5px;
            opacity: 0.9;
        }
        
        .add-user-btn {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 50px;
            font-size: 16px;
            cursor: pointer;
            font-family: 'Segoe Script', cursive;
            margin-bottom: 30px;
            transition: 0.3s;
        }
        
        .add-user-btn:hover {
            transform: scale(1.02);
        }
        
        .user-table {
            width: 100%;
            border-collapse: collapse;
            background: #f9f9f9;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .user-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
        }
        
        .user-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .user-table tr:hover td {
            background: #f0f0f0;
        }
        
        @media (prefers-color-scheme: dark) {
            .user-table tr:hover td {
                background: #3d3d3d;
            }
        }
        
        .action-btns {
            display: flex;
            gap: 10px;
        }
        
        .edit-btn, .delete-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .edit-btn {
            background: #3498db;
            color: white;
        }
        
        .edit-btn:hover {
            background: #2980b9;
        }
        
        .delete-btn {
            background: #e74c3c;
            color: white;
        }
        
        .delete-btn:hover {
            background: #c0392b;
        }
        
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
        }
        
        @media (prefers-color-scheme: dark) {
            .message.success {
                background: #1e4620;
                color: #7ae582;
            }
            .message.error {
                background: #5c1a1f;
                color: #ff8a92;
            }
        }
        
        /* Модальное окно */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-content h2 {
            margin-bottom: 20px;
            color: #667eea;
        }
        
        .modal-content input, .modal-content select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            font-family: inherit;
        }
        
        .modal-content input:focus, .modal-content select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .modal-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .save-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
        }
        
        .cancel-btn {
            background: #999;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
        }
        
        .role-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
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
            .user-table {
                font-size: 12px;
            }
            .user-table th, .user-table td {
                padding: 8px;
            }
            .action-btns {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">👑 Админ-панель Convenience</div>
        <div class="user-info">
            👤 <span><?php echo htmlspecialchars($user_name); ?></span>
            <form method="POST" action="logout.php" style="display: inline;">
                <button type="submit" class="logout-btn">Выйти</button>
            </form>
        </div>
    </div>
    
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Вернуться в панель</a>
        
        <h1>👑 Административная панель</h1>
        <div class="subtitle">Управление пользователями системы</div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($users); ?></div>
                <div class="stat-label">Всего пользователей</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                        $directors = 0;
                        foreach ($users as $user) {
                            if ($user['role'] === 'director') $directors++;
                        }
                        echo $directors;
                    ?>
                </div>
                <div class="stat-label">Директоров</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                        $managers = 0;
                        foreach ($users as $user) {
                            if ($user['role'] !== 'director') $managers++;
                        }
                        echo $managers;
                    ?>
                </div>
                <div class="stat-label">Менеджеров</div>
            </div>
        </div>
        
        <div style="text-align: right; margin-bottom: 20px;">
            <button class="add-user-btn" onclick="openAddModal()">➕ Добавить пользователя</button>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ФИО</th>
                        <th>Телефон</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo getRoleName($user['role']); ?></td>
                            <td><?php echo isset($user['created_at']) ? date('d.m.Y H:i', strtotime($user['created_at'])) : '—'; ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="?edit=<?php echo $user['id']; ?>" class="edit-btn">✏️ Ред.</a>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="?delete=<?php echo $user['id']; ?>" class="delete-btn" onclick="return confirm('Вы уверены, что хотите удалить пользователя <?php echo htmlspecialchars($user['full_name']); ?>?')">🗑️ Удалить</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Модальное окно редактирования -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>✏️ Редактирование пользователя</h2>
            <form method="POST">
                <input type="hidden" name="user_id" id="edit_user_id">
                <input type="hidden" name="edit_user" value="1">
                
                <label>ФИО:</label>
                <input type="text" name="full_name" id="edit_full_name" required>
                
                <label>Телефон:</label>
                <input type="tel" name="phone" id="edit_phone" pattern="8[0-9]{10}" required>
                
                <label>Email:</label>
                <input type="email" name="email" id="edit_email" required>
                
                <label>Роль:</label>
                <select name="role" id="edit_role">
                    <option value="director">👑 Директор</option>
                    <option value="product">📦 Продукт менеджер</option>
                    <option value="place">🏢 Фасилити</option>
                    <option value="junior">👶 Джуниор менеджер</option>
                    <option value="instructor">📚 Инструктор</option>
                    <option value="chk">✓ ЧК</option>
                </select>
                
                <div class="modal-buttons">
                    <button type="button" class="cancel-btn" onclick="closeModal()">Отмена</button>
                    <button type="submit" class="save-btn">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Модальное окно добавления -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h2>➕ Добавление пользователя</h2>
            <form method="POST">
                <input type="hidden" name="add_user" value="1">
                
                <label>ФИО:</label>
                <input type="text" name="full_name" required minlength="5">
                
                <label>Дата рождения:</label>
                <input type="date" name="birth_date" required>
                
                <label>Телефон:</label>
                <input type="tel" name="phone" pattern="8[0-9]{10}" placeholder="89001234567" required>
                
                <label>Email:</label>
                <input type="email" name="email" placeholder="user@example.com" required>
                
                <label>Пароль:</label>
                <input type="password" name="password" minlength="6" required>
                
                <label>Роль:</label>
                <select name="role">
                    <option value="director">👑 Директор</option>
                    <option value="product">📦 Продукт менеджер</option>
                    <option value="place">🏢 Фасилити</option>
                    <option value="junior">👶 Джуниор менеджер</option>
                    <option value="instructor">📚 Инструктор</option>
                    <option value="chk">✓ ЧК</option>
                </select>
                
                <div class="modal-buttons">
                    <button type="button" class="cancel-btn" onclick="closeAddModal()">Отмена</button>
                    <button type="submit" class="save-btn">Добавить</button>
                </div>
            </form>
        </div>
    </div>
    
    <footer>
        <p>© 2026 Pushk1n. Все права защищены</p>
        <p>Административная панель Convenience</p>
    </footer>
    
    <script>
        // Открытие модального окна редактирования
        <?php if ($editUser): ?>
            document.getElementById('editModal').classList.add('active');
            document.getElementById('edit_user_id').value = <?php echo $editUser['id']; ?>;
            document.getElementById('edit_full_name').value = '<?php echo htmlspecialchars($editUser['full_name']); ?>';
            document.getElementById('edit_phone').value = '<?php echo htmlspecialchars($editUser['phone']); ?>';
            document.getElementById('edit_email').value = '<?php echo htmlspecialchars($editUser['email']); ?>';
            document.getElementById('edit_role').value = '<?php echo htmlspecialchars($editUser['role']); ?>';
        <?php endif; ?>
        
        function openAddModal() {
            document.getElementById('addModal').classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('editModal').classList.remove('active');
            window.location.href = 'admin_panel.php';
        }
        
        function closeAddModal() {
            document.getElementById('addModal').classList.remove('active');
        }
        
        // Закрытие по клику вне окна
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
                if (event.target.id === 'editModal') {
                    window.location.href = 'admin_panel.php';
                }
            }
        }
    </script>
</body>
</html>