<?php
require_once 'config.php';
require_once 'functions.php';

$message = '';
$message_type = '';

// Обробка AJAX-запитів
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    
    $data = [
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'q1' => $_POST['q1'] ?? '',
        'q2' => $_POST['q2'] ?? '',
        'q3' => $_POST['q3'] ?? '',
        'q4' => $_POST['q4'] ?? '',
        'q5' => $_POST['q5'] ?? ''
    ];
    
    if (saveSurvey($data)) {
        echo json_encode([
            'success' => true,
            'message' => '✅ Анкету успішно збережено!',
            'timestamp' => date('d.m.Y H:i:s')
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => '❌ Помилка при збереженні анкети!'
        ]);
    }
    exit;
}

// Обробка звичайних POST-запитів (без AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'q1' => $_POST['q1'],
        'q2' => $_POST['q2'],
        'q3' => $_POST['q3'],
        'q4' => $_POST['q4'],
        'q5' => $_POST['q5']
    ];
    
    if (saveSurvey($data)) {
        $message = "✅ Анкету успішно збережено! Час заповнення: " . date('H:i:s');
        $message_type = 'success';
        $success_time = date('d.m.Y H:i:s');
    } else {
        $message = "❌ Помилка при збереженні анкети!";
        $message_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Анкета вболівальника - NAVI CS2 (jQuery версія)</title>
    <link rel="stylesheet" href="navi.css">
    <style>
        .survey-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .survey-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .survey-form {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            padding: 30px;
            border-radius: 12px;
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 212, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #ffd400;
            font-weight: 600;
            font-size: 16px;
        }
        
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 12px 15px;
            background: rgba(11, 18, 32, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-family: inherit;
        }
        
        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .submit-btn {
            background: #ffd400;
            color: black;
            border: none;
            padding: 15px 40px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s;
        }
        
        .submit-btn:hover {
            background: #ffed4e;
            transform: translateY(-2px);
        }
        
        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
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
        
        .nav-btn:hover {
            background: rgba(255, 212, 0, 0.1);
        }
        
        .message-box {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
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
        
        .survey-title {
            color: #ffd400;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .survey-subtitle {
            color: #9aa4b2;
            font-size: 1.1rem;
            margin-bottom: 30px;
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
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="logo-center">
                <img src="Natus_Vincere_Logo.png" alt="NAVI logo" class="navi-logo-img">
            </div>
            
            <div class="php-nav">
                <a href="index.php">← Головна</a>
                <a href="survey.php">📝 Анкета (XMLHttpRequest)</a>
                <a href="survey-jquery.php" class="active">📝 Анкета (jQuery)</a>
                <a href="results.php">📊 Результати</a>
            </div>
        </header>

        <div class="survey-container">
            <div class="survey-header">
                <h1 class="survey-title">📝 Анкета вболівальника NAVI</h1>
                <p class="survey-subtitle">Лабораторна робота №6 (jQuery версія) • Заповніть всі поля</p>
            </div>
            
            <div id="ajax-message" class="message-box" style="display: none;"></div>
            
            <?php if ($message): ?>
                <div class="message-box message-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                    <?php if ($message_type == 'success'): ?>
                        <p style="margin-top: 10px; font-size: 0.9rem; color: #27ae60;">
                            <strong>Час заповнення:</strong> <?php echo $success_time; ?>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form id="survey-form" class="survey-form">
                <div class="form-group">
                    <label class="form-label">👤 Ваше ім'я:</label>
                    <input type="text" name="name" class="form-input" placeholder="Введіть ваше ім'я" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">📧 Ваш email:</label>
                    <input type="email" name="email" class="form-input" placeholder="example@gmail.com" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">🎮 1. Ваш улюблений гравець у NAVI?</label>
                    <select name="q1" class="form-select" required>
                        <option value="">-- Оберіть гравця --</option>
                        <option value="b1t">b1t</option>
                        <option value="w0nderful">w0nderful</option>
                        <option value="Aleksib">Aleksib</option>
                        <option value="IM">IM</option>
                        <option value="makazze">makazze</option>
                        <option value="Blad3">Blad3 (тренер)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">⏳ 2. Скільки років ви вболіваєте за NAVI?</label>
                    <select name="q2" class="form-select" required>
                        <option value="">-- Оберіть варіант --</option>
                        <option value="Менше 1 року">Менше 1 року</option>
                        <option value="1-3 роки">1-3 роки</option>
                        <option value="3-5 років">3-5 років</option>
                        <option value="5+ років">5+ років</option>
                        <option value="З часів CS 1.6">З часів CS 1.6</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">🏆 3. Який найкращий момент NAVI за всю історію?</label>
                    <select name="q3" class="form-select" required>
                        <option value="">-- Оберіть варіант --</option>
                        <option value="Перемога на PGL Major Stockholm 2021">PGL Major Stockholm 2021</option>
                        <option value="Золотий слім Intel Grand Slam">Intel Grand Slam</option>
                        <option value="Епоха s1mple">Епоха s1mple</option>
                        <option value="Перший Major 2010">Перший Major 2010</option>
                        <option value="Поточна команда CS2">Поточна команда CS2</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">⭐ 4. Наскільки ви задоволені поточною командою CS2?</label>
                    <select name="q4" class="form-select" required>
                        <option value="">-- Оберіть оцінку --</option>
                        <option value="Дуже задоволений">Дуже задоволений ⭐⭐⭐⭐⭐</option>
                        <option value="Задоволений">Задоволений ⭐⭐⭐⭐</option>
                        <option value="Нейтрально">Нейтрально ⭐⭐⭐</option>
                        <option value="Не задоволений">Не задоволений ⭐⭐</option>
                        <option value="Дуже незадоволений">Дуже незадоволений ⭐</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">💡 5. Що, на вашу думку, потрібно покращити в команді?</label>
                    <textarea name="q5" class="form-textarea" placeholder="Ваші пропозиції та побажання..." required></textarea>
                </div>
                
                <button type="submit" class="submit-btn" id="submit-btn">📤 Відправити анкету</button>
                
                <p style="text-align: center; margin-top: 20px; color: #9aa4b2; font-size: 0.9rem;">
                    Усі дані зберігаються анонімно у папці <code>survey/</code>
                </p>
            </form>
        </div>
    </div>
    
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // AJAX обробка форми анкети за допомогою jQuery
        $(document).ready(function() {
            $('#survey-form').on('submit', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const $submitBtn = $('#submit-btn');
                const $messageBox = $('#ajax-message');
                const originalButtonText = $submitBtn.text();
                
                // Вимкнення кнопки під час відправлення
                $submitBtn.prop('disabled', true).text('⏳ Відправлення...');
                
                // jQuery AJAX запит
                $.ajax({
                    url: 'survey-jquery.php',
                    type: 'POST',
                    data: $form.serialize(),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    dataType: 'json',
                    success: function(response) {
                        // Показування повідомлення про успіх
                        $messageBox
                            .html(response.message + '<br><small style="font-size: 0.85rem; margin-top: 8px; display: block;">Час заповнення: ' + response.timestamp + '</small>')
                            .removeClass('message-error')
                            .addClass('message-success')
                            .show();
                        
                        // Очищення форми
                        $form.reset();
                        $form[0].reset();
                        
                        // Прихування повідомлення через 5 секунд
                        setTimeout(function() {
                            $messageBox.fadeOut();
                        }, 5000);
                        
                        // Повернення стану кнопки
                        $submitBtn.prop('disabled', false).text(originalButtonText);
                    },
                    error: function(xhr, status, error) {
                        let errorMessage = '❌ Помилка при відправленні анкети!';
                        if (xhr.status === 500) {
                            errorMessage = '❌ Помилка на сервері при збереженні!';
                        } else if (status === 'error') {
                            errorMessage = '❌ Помилка мережі! Спробуйте ще раз.';
                        }
                        
                        $messageBox
                            .text(errorMessage)
                            .removeClass('message-success')
                            .addClass('message-error')
                            .show();
                        
                        // Повернення стану кнопки
                        $submitBtn.prop('disabled', false).text(originalButtonText);
                    }
                });
            });
        });
    </script>
</body>
</html>
