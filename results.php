<?php
require_once 'config.php';
require_once 'functions.php';

$surveys = getSurveys();
$total = count($surveys);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Результати анкет - NAVI CS2</title>
    <link rel="stylesheet" href="navi.css">
    <style>
        .results-container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .results-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .stats-box {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 212, 0, 0.1);
        }
        
        .survey-item {
            background: rgba(26, 31, 46, 0.8);
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 4px solid #ffd400;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        
        .survey-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .survey-content {
            background: rgba(11, 18, 32, 0.8);
            padding: 20px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            white-space: pre-wrap;
            font-size: 14px;
            line-height: 1.5;
            color: #e0e0e0;
            overflow-x: auto;
        }
        
        .no-results {
            text-align: center;
            padding: 60px 30px;
            background: rgba(26, 31, 46, 0.8);
            border-radius: 12px;
            color: #9aa4b2;
        }
        
        .nav-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .nav-btn {
            background: rgba(26, 31, 46, 0.9);
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid rgba(255, 212, 0, 0.3);
            font-weight: 500;
        }
        
        .results-title {
            color: #ffd400;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .stats-title {
            color: #ffd400;
            font-size: 1.3rem;
            margin-bottom: 15px;
        }
        
        .explanation-box {
            background: rgba(26, 31, 46, 0.8);
            padding: 25px;
            border-radius: 12px;
            margin-top: 40px;
            border: 1px solid rgba(255, 212, 0, 0.1);
        }
        
        code {
            background: rgba(0, 0, 0, 0.3);
            padding: 2px 6px;
            border-radius: 4px;
            color: #ffd400;
            font-family: monospace;
        }
        
        .file-name {
            color: #ffd400;
            font-weight: bold;
        }
        
        .file-date {
            color: #9aa4b2;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="logo-center">
                <img src="Natus_Vincere_Logo.png" alt="NAVI logo" class="navi-logo-img">
            </div>
            
            <div class="nav-buttons">
                <a href="index.php" class="nav-btn">🏠 На головну</a>
                <a href="survey.php" class="nav-btn">📝 Анкета (XMLHttpRequest)</a>
                <a href="survey-jquery.php" class="nav-btn">📝 Анкета (jQuery)</a>
            </div>
        </header>

        <div class="results-container">
            <div class="results-header">
                <h1 class="results-title">📊 Результати анкетування</h1>
                <p style="color: #9aa4b2; font-size: 1.1rem;">Лабораторна робота №6 • Всі заповнені анкети</p>
            </div>
            
            <!-- Статистика -->
            <div class="stats-box">
                <h2 class="stats-title">📈 Статистика</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div>
                        <p style="font-size: 0.9rem; color: #9aa4b2;">Всього анкет:</p>
                        <p style="font-size: 2rem; color: #ffd400; font-weight: bold;"><?php echo $total; ?></p>
                    </div>
                    <div>
                        <p style="font-size: 0.9rem; color: #9aa4b2;">Остання анкета:</p>
                        <p style="font-size: 1.2rem; color: white;">
                            <?php echo $total > 0 ? $surveys[0]['date'] : 'ще немає'; ?>
                        </p>
                    </div>
                    <div>
                        <p style="font-size: 0.9rem; color: #9aa4b2;">Папка збереження:</p>
                        <p style="font-size: 1.2rem; color: white;"><code>survey/</code></p>
                    </div>
                </div>
            </div>

            <!-- Список анкет -->
            <?php if ($total > 0): ?>
                <h2 style="color: #ffd400; margin: 40px 0 20px;">📋 Всі анкети (від нових до старих):</h2>
                
                <?php foreach ($surveys as $survey): ?>
                    <div class="survey-item">
                        <div class="survey-header">
                            <div>
                                <span class="file-name">📄 <?php echo htmlspecialchars($survey['file']); ?></span>
                                <p class="file-date">Дата заповнення: <?php echo $survey['date']; ?></p>
                            </div>
                        </div>
                        <div class="survey-content">
                            <?php echo htmlspecialchars($survey['content']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <h3 style="color: #9aa4b2; margin-bottom: 20px;">😔 Анкет ще немає</h3>
                    <p style="margin-bottom: 25px;">Станьте першим, хто заповнить анкету вболівальника NAVI!</p>
                    <a href="survey.php" style="background: #ffd400; color: black; padding: 12px 30px; text-decoration: none; border-radius: 8px; font-weight: bold;">
                        📝 Заповнити першу анкету
                    </a>
                </div>
            <?php endif; ?>

            <!-- Пояснення для лабораторної -->
            <div class="explanation-box">
                <h3 style="color: #ffd400; margin-bottom: 20px;">📝 Пояснення для лабораторної роботи №6</h3>
                
                <h4 style="color: white; margin: 15px 0 10px;">include vs require:</h4>
                <ul style="margin-left: 20px; color: #ccc; line-height: 1.6;">
                    <li><code>include</code> - підключає файл, при помилці виводить warning (попередження)</li>
                    <li><code>require</code> - підключає файл, при помилці зупиняє виконання (fatal error)</li>
                    <li><code>include_once</code> - підключає файл тільки один раз (перевіряє чи вже підключений)</li>
                    <li><code>require_once</code> - обов'язково підключає файл тільки один раз</li>
                </ul>
                
                <div style="background: rgba(0, 0, 0, 0.2); padding: 15px; border-radius: 8px; margin-top: 20px;">
                    <p style="color: #9aa4b2; margin-bottom: 10px;"><strong>У цьому проекті використано:</strong></p>
                    <p><code>require_once 'config.php';</code> - конфігурація обов'язкова для роботи</p>
                    <p><code>require_once 'functions.php';</code> - функції потрібні для роботи з анкетами</p>
                </div>
                
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.05);">
                    <p style="color: #9aa4b2;"><strong>Метод POST:</strong> Використовується для безпечної передачі даних з форми анкети.</p>
                    <p style="color: #9aa4b2;"><strong>Збереження:</strong> Дані зберігаються у текстових файлах у папці <code>survey/</code>.</p>
                    <p style="color: #9aa4b2;"><strong>Формат імені файлу:</strong> <code>survey_РРРР-ММ-ДД_ГГ-ХХ-СС.txt</code></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>