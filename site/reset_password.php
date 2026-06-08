<?php
// reset_password.php - Сброс пароля

require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Password.html');
    exit();
}

$full_name = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$new_password = $_POST['new_password'] ?? '';

$errors = [];

if (empty($full_name) || strlen($full_name) < 9) {
    $errors[] = "Введите корректное ФИО";
}

if (empty($phone) || !preg_match('/^8[0-9]{10}$/', $phone)) {
    $errors[] = "Некорректный номер телефона";
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Некорректный email";
}

if (empty($new_password) || strlen($new_password) < 8 || strlen($new_password) > 15) {
    $errors[] = "Пароль должен быть от 8 до 15 символов";
}

if (!empty($errors)) {
    $error_msg = urlencode(implode(", ", $errors));
    header("Location: Password.html?error=$error_msg");
    exit();
}

// Проверяем, существует ли пользователь с такими данными
$user = $db->findUserByFields([
    'full_name' => $full_name,
    'phone' => $phone,
    'email' => $email
]);

if (!$user) {
    header("Location: Password.html?error=Пользователь с такими данными не найден");
    exit();
}

// Обновляем пароль
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
$result = $db->updateUser($user['id'], ['password' => $hashed_password]);

if ($result) {
    header("Location: Password.html?success=1");
    exit();
} else {
    header("Location: Password.html?error=Ошибка при смене пароля");
    exit();
}
?>