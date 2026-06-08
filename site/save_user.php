<?php
// save_user.php - Обработка регистрации пользователя

session_start();
require_once 'database.php';

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Registration.html');
    exit();
}

// Функция для валидации и очистки данных
function validateAndSanitize($data) {
    return htmlspecialchars(trim($data));
}

// Получаем данные из формы
$full_name = validateAndSanitize($_POST['full_name'] ?? '');
$birth_date = validateAndSanitize($_POST['birth_date'] ?? '');
$phone = validateAndSanitize($_POST['phone'] ?? '');
$email = validateAndSanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$citizenship = validateAndSanitize($_POST['citizenship'] ?? 'RU');
$worked_before = validateAndSanitize($_POST['worked_before'] ?? 'no');
$role = validateAndSanitize($_POST['role'] ?? 'junior');

// Валидация
$errors = [];

if (empty($full_name) || strlen($full_name) < 9 || strlen($full_name) > 30) {
    $errors[] = "ФИО должно быть от 9 до 30 символов";
}

if (empty($birth_date)) {
    $errors[] = "Дата рождения обязательна";
}

if (empty($phone) || !preg_match('/^8[0-9]{10}$/', $phone)) {
    $errors[] = "Некорректный номер телефона (формат: 8XXXXXXXXXX)";
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Некорректный email";
}

if (empty($password) || strlen($password) < 8 || strlen($password) > 15) {
    $errors[] = "Пароль должен быть от 8 до 15 символов";
}

// Если есть ошибки, возвращаем на страницу регистрации
if (!empty($errors)) {
    $error_msg = urlencode(implode(", ", $errors));
    header("Location: Registration.html?error=$error_msg");
    exit();
}

// Хешируем пароль
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Обработка аватарки
$avatar_path = null;
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = 'uploads/avatars/';
    
    // Создаем директорию, если её нет
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $file_extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (in_array(strtolower($file_extension), $allowed_extensions)) {
        $avatar_path = $upload_dir . time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $phone) . '.' . $file_extension;
        
        if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $avatar_path)) {
            $avatar_path = null;
        }
    }
}

// Проверяем, не существует ли уже пользователь с таким телефоном или email
if ($db->userExists($phone, $email)) {
    header("Location: Registration.html?error=Пользователь с таким телефоном или email уже существует");
    exit();
}

// Сохраняем пользователя в базу данных
$userData = [
    'full_name' => $full_name,
    'birth_date' => $birth_date,
    'phone' => $phone,
    'email' => $email,
    'password' => $hashed_password,
    'citizenship' => $citizenship,
    'avatar' => $avatar_path,
    'worked_before' => $worked_before,
    'role' => $role,
    'created_at' => date('Y-m-d H:i:s')
];

$userId = $db->insertUser($userData);

if ($userId) {
    // Автоматически авторизуем пользователя после регистрации
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $full_name;
    $_SESSION['user_role'] = $role;
    $_SESSION['user_phone'] = $phone;
    $_SESSION['user_email'] = $email;
    
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: Registration.html?error=Ошибка при сохранении данных. Попробуйте еще раз.");
    exit();
}
?>