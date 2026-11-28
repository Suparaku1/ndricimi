<?php
// test_chatbot.php

function testTinyLlamaResponse($question) {
    $url = 'http://localhost:11435/api/generate';
    $prompt = "You are a helpful assistant. Answer concisely in 1-2 sentences.\n\nQuestion: $question";
    
    $data = [
        'model' => 'tinyllama',
        'prompt' => $prompt,
        'stream' => false,
        'options' => [
            'num_ctx' => 512,
            'temperature' => 0.3
        ]
    ];
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 60,
        CURLOPT_CONNECTTIMEOUT => 30
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        return ['error' => "HTTP $httpCode", 'response' => null];
    }
    
    return json_decode($response, true);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TinyLlama Chatbot Test</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; margin: 0; padding: 20px; background: #f8fafc; color: #334155; }
        .container { max-width: 800px; margin: 0 auto; }
        header { text-align: center; margin-bottom: 30px; }
        h1 { color: #1e293b; margin-bottom: 5px; }
        .subtitle { color: #64748b; font-size: 1.1rem; }
        
        .test-case { background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; }
        .question { font-weight: 600; color: #3b82f6; margin-bottom: 10px; font-size: 1.1rem; }
        .response { padding: 15px; background: #f1f5f9; border-radius: 8px; border-left: 4px solid #10b981; margin-top: 10px; }
        .response.error { border-color: #ef4444; background: #fef2f2; }
        .meta { font-size: 0.85rem; color: #64748b; margin-top: 8px; }
        
        .test-form { background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 25px; margin-top: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e293b; }
        input[type="text"] { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; }
        button { background: #3b82f6; color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-size: 1rem; font-weight: 600; transition: background 0.2s; }
        button:hover { background: #2563eb; }
        
        .connection-test { background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 25px; }
        .connection-status { display: inline-block; padding: 6px 12px; border-radius: 20px; font-weight: 600; }
        .status-success { background: #dcfce7; color: #166534; }
        .status-error { background: #fee2e2; color: #b91c1c; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>TinyLlama Chatbot Test</h1>
            <p class="subtitle">Lighting Systems Assistant</p>
        </header>
        
        <section class="connection-test">
            <h2>Connection Test</h2>
            <?php
            // Test Ollama connection
            $ollamaTest = @file_get_contents('http://localhost:11435', false, stream_context_create(['http' => ['timeout' => 3]]));
            $ollamaStatus = $ollamaTest !== false ? 
                '<span class="connection-status status-success">Ollama is running</span>' : 
                '<span class="connection-status status-error">Ollama not responding</span>';
            
            // Test database connection
            try {
                $pdo = new PDO("mysql:host=localhost;dbname=sistemi_ndricimit", 'root', '');
                $dbStatus = '<span class="connection-status status-success">Database connected</span>';
            } catch (PDOException $e) {
                $dbStatus = '<span class="connection-status status-error">DB Error: ' . htmlspecialchars($e->getMessage()) . '</span>';
            }
            ?>
            <p><strong>Ollama Status:</strong> <?= $ollamaStatus ?></p>
            <p><strong>Database Status:</strong> <?= $dbStatus ?></p>
        </section>
        
        <h2>Test Questions</h2>
        
        <?php
        $testQuestions = [
            "What is a lighting system?",
            "How does an LED bulb work?",
            "What are the advantages of LED lighting?",
            "How can I save energy with lighting systems?",
            "What is a motion sensor in lighting?"
        ];
        
        foreach ($testQuestions as $question) {
            $startTime = microtime(true);
            $response = testTinyLlamaResponse($question);
            $responseTime = round((microtime(true) - $startTime) * 1000, 0);
            
            $responseText = $response['response'] ?? 'No response';
            $error = isset($response['error']) ? $response['error'] : null;
            ?>
            <div class="test-case">
                <div class="question"><?= htmlspecialchars($question) ?></div>
                <div class="response <?= $error ? 'error' : '' ?>">
                    <?= nl2br(htmlspecialchars($responseText)) ?>
                    <?php if ($error): ?>
                        <div class="meta error">Error: <?= $error ?></div>
                    <?php else: ?>
                        <div class="meta">Response time: <?= $responseTime ?> ms</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php } ?>
        
        <section class="test-form">
            <h2>Custom Question Test</h2>
            <form method="post">
                <div class="form-group">
                    <label for="custom-question">Enter your question:</label>
                    <input type="text" id="custom-question" name="custom_question" required placeholder="E.g. How to install a lighting system?">
                </div>
                <button type="submit">Test</button>
            </form>
            
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['custom_question'])) {
                $customQuestion = $_POST['custom_question'];
                $startTime = microtime(true);
                $response = testTinyLlamaResponse($customQuestion);
                $responseTime = round((microtime(true) - $startTime) * 1000, 0);
                
                $responseText = $response['response'] ?? 'No response';
                $error = isset($response['error']) ? $response['error'] : null;
                ?>
                <div class="test-case" style="margin-top: 25px;">
                    <div class="question"><?= htmlspecialchars($customQuestion) ?></div>
                    <div class="response <?= $error ? 'error' : '' ?>">
                        <?= nl2br(htmlspecialchars($responseText)) ?>
                        <?php if ($error): ?>
                            <div class="meta error">Error: <?= $error ?></div>
                        <?php else: ?>
                            <div class="meta">Response time: <?= $responseTime ?> ms</div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php } ?>
        </section>
    </div>
</body>
</html>