<?php
require_once 'database.php';
$users = $db->getAllUsers();
echo "<h1>Зарегистрированные пользователи</h1>";
echo "<pre>";
foreach ($users as $user) {
    echo "ID: " . $user['id'] . "\n";
    echo "ФИО: " . $user['full_name'] . "\n";
    echo "Телефон: " . $user['phone'] . "\n";
    echo "Email: " . $user['email'] . "\n";
    echo "Роль: " . $user['role'] . "\n";
    echo "Пароль (хеш): " . $user['password'] . "\n";
    echo "---\n";
}
echo "</pre>";
echo "<h2>Проверка конкретного телефона</h2>";
echo '<form method="GET">';
echo '<input type="text" name="check_phone" placeholder="Введите телефон">';
echo '<button type="submit">Проверить</button>';
echo '</form>';
if (isset($_GET['check_phone'])) {
    $phone = trim($_GET['check_phone']);
    $user = $db->findUser('phone', $phone);
    if ($user) {
        echo "<p style='color:green'>✅ Пользователь найден!</p>";
        echo "<pre>" . print_r($user, true) . "</pre>";
    } else {
        echo "<p style='color:red'>❌ Пользователь с телефоном $phone не найден</p>";
    }
}
?>