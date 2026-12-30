<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

function reply($t) { echo json_encode(['response' => $t], JSON_UNESCAPED_UNICODE); exit; }

$data = json_decode(file_get_contents('php://input'), true);
$message = trim($data['message'] ?? '');
$userId = substr((string)($data['user_id'] ?? 'anon'), 0, 50);
if ($message === '') reply('Ju lutem shkruani një mesazh.');
$message = mb_substr($message, 0, 1000);

$pdo = Database::getInstance();
function save($pdo, $u, $m, $isUser) {
    try {
        $pdo->prepare("INSERT INTO chat_messages (user_id, message, is_user, created_at) VALUES (?, ?, ?, NOW())")->execute([$u, $m, $isUser]);
    } catch (PDOException $e) { error_log('chat save: ' . $e->getMessage()); }
}

// Historiku i fundit i bisedës
$history = [];
try {
    $st = $pdo->prepare("SELECT message, is_user FROM chat_messages WHERE user_id = ? ORDER BY id DESC LIMIT 6");
    $st->execute([$userId]);
    foreach (array_reverse($st->fetchAll(PDO::FETCH_ASSOC)) as $r) {
        $history[] = ['role' => $r['is_user'] ? 'user' : 'assistant', 'content' => $r['message']];
    }
} catch (PDOException $e) {}

save($pdo, $userId, $message, 1);

$key = getenv('GROQ_API_KEY');
if (!$key) reply('Chatbot-i nuk është konfiguruar: mungon GROQ_API_KEY.');

$system = "Ti je asistenti virtual i Klubit të Robotikës dhe faqes 'Sistemi Inteligjent i Ndriçimit' (ndriçim inteligjent për shtëpi, hotele, biznese dhe qytete). "
        . "Përgjigju shkurt (1-3 fjali) në gjuhën që përdor përdoruesi (parazgjedhja: shqip). Mos shpik çmime apo fakte që nuk i di.";
$messages = array_merge([['role' => 'system', 'content' => $system]], $history, [['role' => 'user', 'content' => $message]]);

$ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $key],
    CURLOPT_POSTFIELDS => json_encode([
        'model' => getenv('GROQ_MODEL') ?: 'openai/gpt-oss-120b',
        'messages' => $messages, 'max_completion_tokens' => 1024, 'reasoning_effort' => 'low', 'temperature' => 0.4,
    ]),
    CURLOPT_TIMEOUT => 60,
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
if ($resp === false) { error_log('groq: ' . curl_error($ch)); reply('Nuk u lidha me shërbimin e AI. Provo përsëri.'); }
curl_close($ch);

$j = json_decode($resp, true);
$bot = $j['choices'][0]['message']['content'] ?? null;
if ($code !== 200 || !$bot) {
    error_log("groq HTTP $code: $resp");
    reply('Gabim nga shërbimi i AI (HTTP ' . $code . '). Provo përsëri.');
}
$bot = trim($bot);
save($pdo, $userId, $bot, 0);
reply($bot);
