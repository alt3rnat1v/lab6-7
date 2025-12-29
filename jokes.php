<?php
require_once 'config.php';

// Обробка AJAX-запитів для отримання жарту
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    
    $jokes_file = __DIR__ . '/jokes.txt';
    
    if (!file_exists($jokes_file)) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => '❌ Файл з жартами не знайдено!',
            'joke' => ''
        ]);
        exit;
    }
    
    // Читання всіх жартів з файлу
    $jokes = array_filter(array_map('trim', file($jokes_file)));
    
    if (empty($jokes)) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => '❌ Жарти не знайдені у файлі!',
            'joke' => ''
        ]);
        exit;
    }
    
    // Вибір випадкового жарту
    $random_joke = $jokes[array_rand($jokes)];
    
    echo json_encode([
        'success' => true,
        'joke' => $random_joke,
        'total_jokes' => count($jokes),
        'timestamp' => date('d.m.Y H:i:s')
    ]);
    exit;
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>😂 Жарти NAVI — PHP Додаток</title>
    <link rel="stylesheet" href="navi.css">
    <style>
        .jokes-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 40px 30px;
            background: rgba(26, 31, 46, 0.95);
            border-radius: 15px;
            border: 2px solid rgba(255, 212, 0, 0.2);
            text-align: center;
        }

        .jokes-title {
            color: #ffd400;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .jokes-subtitle {
            color: #9aa4b2;
            font-size: 1rem;
            margin-bottom: 30px;
        }

        .joke-display {
            background: rgba(11, 18, 32, 0.8);
            border: 2px solid rgba(255, 212, 0, 0.2);
            border-radius: 12px;
            padding: 30px;
            margin: 30px 0;
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
            line-height: 1.6;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .joke-display.loading {
            opacity: 0.7;
            color: #ffd400;
        }

        .joke-loading {
            display: none;
            text-align: center;
        }

        .joke-loading.active {
            display: block;
        }

        .joke-spinner {
            border: 3px solid rgba(255, 212, 0, 0.2);
            border-top: 3px solid #ffd400;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin: 30px 0;
            flex-wrap: wrap;
        }

        .joke-btn {
            padding: 12px 30px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-primary {
            background: #ffd400;
            color: black;
        }

        .btn-primary:hover {
            background: #ffed4e;
            transform: translateY(-2px);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: rgba(26, 31, 46, 0.9);
            color: white;
            border: 1px solid rgba(255, 212, 0, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 212, 0, 0.1);
            color: #ffd400;
        }

        .message-box {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .message-success {
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.3);
        }

        .message-error {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
        }

        .joke-counter {
            color: #9aa4b2;
            font-size: 0.9rem;
            margin-top: 20px;
        }

        .php-nav {
            background: rgba(26, 31, 46, 0.9);
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
            border: 1px solid rgba(255, 212, 0, 0.1);
        }

        .php-nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .php-nav a:hover {
            background: rgba(255, 212, 0, 0.1);
            color: #ffd400;
        }

        .php-nav a.active {
            color: #ffd400;
            background: rgba(255, 212, 0, 0.1);
        }

        .logo-center {
            text-align: center;
            margin-bottom: 20px;
        }

        .navi-logo-svg {
            max-width: 300px;
            margin: 0 auto;
            display: block;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="logo-center">
                <svg class="navi-logo-svg" viewBox="0 0 300 100">
                    <rect width="300" height="100" fill="none"/>
                    <text x="150" y="65" text-anchor="middle" 
                          font-family="Arial, sans-serif" 
                          font-weight="900" 
                          font-size="52" 
                          fill="#ffd400"
                          style="letter-spacing: 2px;">
                        NAVI
                    </text>
                    <text x="150" y="85" text-anchor="middle"
                          font-family="Arial, sans-serif"
                          font-size="14"
                          fill="#9aa4b2"
                          style="letter-spacing: 3px;">
                        NATUS VINCERE
                    </text>
                </svg>
            </div>

            <div class="php-nav">
                <a href="index.php">← Головна</a>
                <a href="jokes.php" class="active">😂 Жарти</a>
                <a href="survey.php">📝 Анкета (XMLHttpRequest)</a>
                <a href="survey-jquery.php">📝 Анкета (jQuery)</a>
                <a href="results.php">📊 Результати</a>
            </div>
        </header>

        <div class="jokes-container">
            <h1 class="jokes-title">😂 Жарти NAVI</h1>
            <p class="jokes-subtitle">Розсмішуйся під час завантаження жартів про NAVI!</p>

            <div id="error-message" class="message-box message-error" style="display: none;"></div>

            <div class="joke-display" id="joke-display">
                <div id="joke-text" style="display: none;"></div>
                <div id="joke-loading" class="joke-loading active">
                    <div class="joke-spinner"></div>
                    <p>⏳ Завантаження жарту...</p>
                </div>
            </div>

            <div class="button-group">
                <button id="new-joke-btn" class="joke-btn btn-primary">😂 Новий жарт</button>
                <a href="index.php" class="joke-btn btn-secondary">← Повернутись</a>
            </div>

            <div class="joke-counter">
                <p>Всього жартів: <span id="joke-count">?</span></p>
                <p><small>Дата/час: <span id="joke-time">--:--</span></small></p>
            </div>
        </div>
    </div>

    <script>
        const jokeDisplay = document.getElementById('joke-display');
        const jokeText = document.getElementById('joke-text');
        const jokeLoading = document.getElementById('joke-loading');
        const newJokeBtn = document.getElementById('new-joke-btn');
        const errorMessage = document.getElementById('error-message');
        const jokeCount = document.getElementById('joke-count');
        const jokeTime = document.getElementById('joke-time');

        // Завантажити першу жарту при завантаженні сторінки
        document.addEventListener('DOMContentLoaded', function() {
            loadJoke();
        });

        // Додати обробник для кнопки "Новий жарт"
        newJokeBtn.addEventListener('click', function() {
            loadJoke();
        });

        function loadJoke() {
            // Показати завантаження
            jokeLoading.classList.add('active');
            jokeText.style.display = 'none';
            jokeDisplay.classList.add('loading');
            newJokeBtn.disabled = true;
            errorMessage.style.display = 'none';

            // XMLHttpRequest запит до сервера
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'jokes.php', true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            xhr.onload = function() {
                newJokeBtn.disabled = false;
                jokeDisplay.classList.remove('loading');
                jokeLoading.classList.remove('active');

                if (xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.responseText);

                        if (response.success) {
                            jokeText.textContent = response.joke;
                            jokeText.style.display = 'block';
                            jokeCount.textContent = response.total_jokes;
                            jokeTime.textContent = response.timestamp;
                        } else {
                            showError(response.message);
                        }
                    } catch (error) {
                        showError('❌ Помилка при обробці відповіді!');
                    }
                } else {
                    showError('❌ Помилка при завантаженні жарту! Статус: ' + xhr.status);
                }
            };

            xhr.onerror = function() {
                newJokeBtn.disabled = false;
                jokeDisplay.classList.remove('loading');
                jokeLoading.classList.remove('active');
                showError('❌ Помилка мережі! Спробуйте ще раз.');
            };

            xhr.send();
        }

        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
            jokeText.style.display = 'none';
            jokeLoading.classList.remove('active');
        }
    </script>
</body>
</html>
