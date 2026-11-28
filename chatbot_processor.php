<?php
// Konfigurimi i databazës
$host = 'localhost';
$dbname = 'sistemi_ndricimit';
$username = 'root';
$password = '';

// Krijimi i PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die(json_encode(['response' => 'Database connection error: ' . $e->getMessage()]));
}

// Merr të dhënat nga front-endi
$data = json_decode(file_get_contents('php://input'), true);
$message = trim($data['message'] ?? '');
$userId = $data['user_id'] ?? '';

if (empty($message)) {
    die(json_encode(['response' => 'Please enter a message']));
}

// Ruaj mesazhin e përdoruesit në databazë
try {
    $stmt = $pdo->prepare("INSERT INTO chat_messages (user_id, message, is_user, created_at) VALUES (?, ?, 1, NOW())");
    $stmt->execute([$userId, $message]);
} catch(PDOException $e) {
    error_log('DB Error: ' . $e->getMessage());
}

// Krijo prompt të thjeshtë
$systemPrompt = "You are a helpful assistant for lighting systems. Answer concisely in 1-2 sentences.\n\nQuestion: $message";

// Thirrje në Ollama API
$apiUrl = 'http://localhost:11435/api/generate';
$requestData = [
    'model' => 'tinyllama',
    'prompt' => $systemPrompt,
    'stream' => false,
    'options' => [
        'num_ctx' => 512,
        'temperature' => 0.3,
        'top_p' => 0.9,
        'num_thread' => 2
    ]
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($requestData),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_TIMEOUT => 120,
    CURLOPT_CONNECTTIMEOUT => 30
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    $errorMsg = curl_error($ch);
    curl_close($ch);
    die(json_encode(['response' => "Connection error: $errorMsg"]));
}

curl_close($ch);

if ($httpCode !== 200) {
    die(json_encode(['response' => "Server error (HTTP $httpCode)"]));
}

$responseData = json_decode($response, true);
$botResponse = $responseData['response'] ?? 'No response received. Please try again.';

// Ruaj përgjigjen në databazë
try {
    $stmt = $pdo->prepare("INSERT INTO chat_messages (user_id, message, is_user, created_at) VALUES (?, ?, 0, NOW())");
    $stmt->execute([$userId, $botResponse]);
} catch(PDOException $e) {
    error_log('DB Error: ' . $e->getMessage());
}

// Kthe përgjigjen
header('Content-Type: application/json');
echo json_encode(['response' => $botResponse]);