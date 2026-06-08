<?php
// login.php - Обработка входа пользователя (отладочная версия)

session_start();
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Entrance.html');
    exit();
}

$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

$errors = [];

if (empty($phone) || !preg_match('/^8[0-9]{10}$/', $phone)) {
    $errors[] = "Некорректный номер телефона";
}

if (empty($password)) {
    $errors[] = "Введите пароль";
}

if (!empty($errors)) {
    $error_msg = urlencode(implode(", ", $errors));
    header("Location: Entrance.html?error=$error_msg&phone=" . urlencode($phone));
    exit();
}

// Отладка: выведем всех пользователей
$allUsers = $db->getAllUsers();
error_log("Все пользователи: " . print_r($allUsers, true));

// Ищем пользователя по номеру телефона
$user = $db->findUser('phone', $phone);

// Отладка: что нашли
error_log("Ищем телефон: " . $phone);
error_log("Найден пользователь: " . print_r($user, true));

if ($user) {
    error_log("Пароль из БД: " . $user['password']);
    error_log("Введенный пароль: " . $password);
    error_log("Проверка пароля: " . (password_verify($password, $user['password']) ? "true" : "false"));
}

if ($user && password_verify($password, $user['password'])) {
    // Успешный вход
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_phone'] = $user['phone'];
    $_SESSION['user_email'] = $user['email'];
    
    header('Location: dashboard.php');
    exit();
} else {
    $error_msg = "Неверный номер телефона или пароль";
    if (!$user) {
        $error_msg = "Пользователь с номером $phone не найден";
    }
    header("Location: Entrance.html?error=" . urlencode($error_msg) . "&phone=" . urlencode($phone));
    exit();
}
?>