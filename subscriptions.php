<?php
// subscriptions.php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputData = file_get_contents('php://input');
    $data = json_json_decode($inputData, true);
    
    $email = isset($data['email']) ? trim($data['email']) : '';
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Некоректний формат email!']);
        exit;
    }
    
    $storageDir = __DIR__ . '/storage';
    $serFile = $storageDir . '/subscriptions.ser';
    $logFile = $storageDir . '/log.txt';
    
    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0777, true);
    }
    
    $subscriptions = [];
    if (file_exists($serFile)) {
        $fileData = file_get_contents($serFile);
        if (!empty($fileData)) {
            $unserialized = unserialize($fileData);
            if (is_array($unserialized)) {
                $subscriptions = $unserialized;
            }
        }
    }
    
    if (in_array($email, $subscriptions)) {
        echo json_encode(['success' => false, 'message' => 'Цей email вже підписаний!']);
        exit;
    }
    
    $subscriptions[] = $email;
    
    if (file_put_contents($serFile, serialize($subscriptions)) !== false) {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] Нова підписка додана для email: " . $email . PHP_EOL;
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        echo json_encode(['success' => true, 'message' => 'Ваш email успішно додано до списку підписок!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Помилка запису даних на сервері.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Недопустимий метод запиту.']);
}