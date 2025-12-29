<?php
// Отримання JSON-даних з json.php
$jsonUrl = 'http://localhost/lab5/json.php';

// Спроба отримати дані за допомогою file_get_contents
if (ini_get('allow_url_fopen')) {
    $jsonData = file_get_contents($jsonUrl);
} else {
    // Альтернатива з використанням curl
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $jsonUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $jsonData = curl_exec($ch);
    curl_close($ch);
}

// Декодування JSON
$surveys = json_decode($jsonData, true);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Перегляд Анкет</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .surveys-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(800px, 1fr));
            gap: 30px;
        }
        
        .survey-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .survey-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-bottom: 4px solid #764ba2;
        }
        
        .survey-header h2 {
            margin: 0 0 10px 0;
            font-size: 1.8em;
        }
        
        .survey-contact {
            font-size: 0.95em;
            opacity: 0.95;
        }
        
        .survey-body {
            padding: 20px;
        }
        
        .answer-item {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .answer-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .question {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.95em;
        }
        
        .answer {
            color: #333;
            font-size: 0.95em;
            line-height: 1.6;
            padding-left: 15px;
            border-left: 3px solid #667eea;
        }
        
        .stats {
            background: #f5f5f5;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #eee;
        }
        
        .stats-number {
            font-size: 2em;
            color: #667eea;
            font-weight: bold;
        }
        
        .no-data {
            background: white;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            color: #666;
            font-size: 1.2em;
        }
        
        @media (max-width: 768px) {
            .surveys-grid {
                grid-template-columns: 1fr;
            }
            
            h1 {
                font-size: 1.8em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Перегляд Анкет NAVI CS2 Вболівальників</h1>
        
        <?php if (is_array($surveys) && count($surveys) > 0): ?>
            <div class="surveys-grid">
                <?php foreach ($surveys as $index => $survey): ?>
                    <div class="survey-card">
                        <div class="survey-header">
                            <h2><?php echo htmlspecialchars($survey['name']); ?></h2>
                            <div class="survey-contact">
                                <strong>Email:</strong> <?php echo htmlspecialchars($survey['email']); ?>
                            </div>
                        </div>
                        <div class="survey-body">
                            <?php if (isset($survey['answers']) && is_array($survey['answers'])): ?>
                                <?php foreach ($survey['answers'] as $num => $item): ?>
                                    <div class="answer-item">
                                        <div class="question">
                                            <?php echo htmlspecialchars($item['question']); ?>
                                        </div>
                                        <div class="answer">
                                            <?php echo htmlspecialchars($item['answer']); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="stats">
                            <div class="stats-number"><?php echo isset($survey['answers']) ? count($survey['answers']) : 0; ?></div>
                            <div>питань</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; color: white; margin-top: 40px;">
                <p>Всього анкет: <strong><?php echo count($surveys); ?></strong></p>
            </div>
        <?php else: ?>
            <div class="no-data">
                ⚠️ На даний момент немає доступних анкет.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
