<?php
// database.php - Исправленная версия

class Database {
    private $db_file = 'users.json';
    
    public function __construct() {
        // Создаем файл базы данных, если его нет
        if (!file_exists($this->db_file)) {
            $initialData = ['users' => [], 'next_id' => 1];
            file_put_contents($this->db_file, json_encode($initialData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }
    
    // Получить всех пользователей
    public function getAllUsers() {
        $content = file_get_contents($this->db_file);
        $data = json_decode($content, true);
        
        // Если файл пустой или поврежден, возвращаем пустой массив
        if (!$data || !isset($data['users'])) {
            return [];
        }
        
        return $data['users'];
    }
    
    // Найти пользователя по условию (точное совпадение)
    public function findUser($field, $value) {
        $users = $this->getAllUsers();
        
        foreach ($users as $user) {
            // Приводим к строке для сравнения
            $userValue = isset($user[$field]) ? (string)$user[$field] : '';
            $searchValue = (string)$value;
            
            if ($userValue === $searchValue) {
                return $user;
            }
        }
        return null;
    }
    
    // Найти пользователя по нескольким полям
    public function findUserByFields($conditions) {
        $users = $this->getAllUsers();
        
        foreach ($users as $user) {
            $match = true;
            foreach ($conditions as $field => $value) {
                $userValue = isset($user[$field]) ? (string)$user[$field] : '';
                $searchValue = (string)$value;
                
                if ($userValue !== $searchValue) {
                    $match = false;
                    break;
                }
            }
            if ($match) {
                return $user;
            }
        }
        return null;
    }
    
    // Добавить нового пользователя
    public function insertUser($userData) {
        $content = file_get_contents($this->db_file);
        $data = json_decode($content, true);
        
        if (!$data) {
            $data = ['users' => [], 'next_id' => 1];
        }
        
        $userData['id'] = $data['next_id'];
        $data['users'][] = $userData;
        $data['next_id']++;
        
        file_put_contents($this->db_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $userData['id'];
    }
    
    // Обновить пользователя
    public function updateUser($id, $updatedData) {
        $content = file_get_contents($this->db_file);
        $data = json_decode($content, true);
        
        if (!$data || !isset($data['users'])) {
            return false;
        }
        
        foreach ($data['users'] as $key => $user) {
            if ($user['id'] == $id) {
                unset($updatedData['id']);
                $data['users'][$key] = array_merge($user, $updatedData);
                file_put_contents($this->db_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                return true;
            }
        }
        return false;
    }
    
    // Получить последний ID
    public function lastInsertRowID() {
        $content = file_get_contents($this->db_file);
        $data = json_decode($content, true);
        return $data['next_id'] - 1;
    }
    
    // Проверка существования пользователя
    public function userExists($phone, $email) {
        $users = $this->getAllUsers();
        foreach ($users as $user) {
            if ($user['phone'] == $phone || $user['email'] == $email) {
                return true;
            }
        }
        return false;
    }
}

// Создаем экземпляр базы данных
$db = new Database();
?>