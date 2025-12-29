<?php
require_once 'config.php';

$survey_count = 0;
$survey_dir = __DIR__ . '/survey/';
if (is_dir($survey_dir)) {
    $survey_count = count(glob($survey_dir . '*.txt'));
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>NAVI — CS2 Esports — PHP Додаток</title>
    <link rel="stylesheet" href="navi.css">
    <style>
        /* Додаткові стилі для PHP секції */
        .php-section {
            background: rgba(26, 31, 46, 0.9);
            padding: 30px;
            border-radius: 15px;
            margin: 40px 0;
            text-align: center;
            border: 2px solid rgba(255, 212, 0, 0.2);
        }
        
        .php-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin: 25px 0;
            flex-wrap: wrap;
        }
        
        .php-btn {
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .php-btn-primary {
            background: #ffd400;
            color: black;
        }
        
        .php-btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid #ffd400;
        }
        
        .php-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 212, 0, 0.2);
        }
        
        .php-stats {
            color: #9aa4b2;
            font-size: 0.9rem;
            margin-top: 15px;
        }
        
        /* Навігація */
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
        
        /* SVG логотип */
        .navi-logo-svg {
            max-width: 300px;
            margin: 0 auto 20px auto;
            display: block;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <!-- Центральний логотип NAVI (SVG) -->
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
            
            <!-- Заголовок під логотипом -->
            <div class="header-center">
                <h1>Natus Vincere — CS2 Команда</h1>
            </div>

            <!-- Навігація PHP -->
            <div class="php-nav">
                <a href="index.php" class="active">🏠 Головна</a>
                <a href="jokes.php">😂 Жарти</a>
                <a href="survey.php">📝 Анкета (XMLHttpRequest)</a>
                <a href="survey-jquery.php">📝 Анкета (jQuery)</a>
                <a href="results.php">📊 Результати (<?php echo $survey_count; ?>)</a>
            </div>
        </header>

        <section class="hero" id="hero">
            <div class="bg-orb" aria-hidden></div>

            <div class="cards" id="cards">
                <!-- Гравці NAVI -->
                <article class="card" data-player="b1t">
                    <div class="player">
                        <img class="avatar-img" src="images/b1t.png" alt="b1t">
                        <div class="meta">
                            <strong>b1t</strong>
                            <small>Основний Rifler</small>
                            <div class="bio">Гравець із сильним позиційним стилем та високою стабільністю у командних турнірах.</div>
                        </div>
                    </div>
                </article>

                <article class="card" data-player="w0nderful">
                    <div class="player">
                        <img class="avatar-img" src="images/w0nderful.png" alt="w0nderful">
                        <div class="meta">
                            <strong>w0nderful</strong>
                            <small>AWPer</small>
                            <div class="bio">Агресивний гравець, часто виконує роль снайпера у раундах.</div>
                        </div>
                    </div>
                </article>

                <article class="card" data-player="Aleksib">
                    <div class="player">
                        <img class="avatar-img" src="images/aleksi.png" alt="Aleksib">
                        <div class="meta">
                            <strong>Aleksib</strong>
                            <small>Ігровий тренер / Тактика</small>
                            <div class="bio">Тактичний лідер, планує командні стратегії та адаптації під опонента.</div>
                        </div>
                    </div>
                </article>

                <article class="card" data-player="IM">
                    <div class="player">
                        <img class="avatar-img" src="images/im.png" alt="IM">
                        <div class="meta">
                            <strong>IM</strong>
                            <small>Lurker / Support</small>
                            <div class="bio">Грає в ролі підтримки/лупера, важливий для обходів і контролю карти.</div>
                        </div>
                    </div>
                </article>

                <article class="card" data-player="makazze">
                    <div class="player">
                        <img class="avatar-img" src="images/makazze.png" alt="makazze">
                        <div class="meta">
                            <strong>makazze</strong>
                            <small>Flex / Support</small>
                            <div class="bio">Гнучкий гравець, підлаштовується під роль, що бракує у матчі.</div>
                        </div>
                    </div>
                </article>

                <article class="card" data-player="Blad3">
                    <div class="player">
                        <img class="avatar-img" src="images/blade.png" alt="Blad3">
                        <div class="meta">
                            <strong>Blad3</strong>
                            <small>Тренер</small>
                            <div class="bio">Головний тренер, відповідає за підготовку та аналіз опонентів.</div>
                        </div>
                    </div>
                </article>
            </div>

            <!-- PHP секція з анкетою -->
            <div class="php-section">
                <h2 style="color: #ffd400; margin-bottom: 20px;">📝 Анкета вболівальника NAVI</h2>
                <p style="margin: 15px 0; font-size: 1.1rem;">Заповніть анкету та станьте частиною спільноти NAVI!</p>
                
                <div class="php-buttons">
                    <a href="survey.php" class="php-btn php-btn-primary">🖊️ Заповнити анкету</a>
                    <a href="results.php" class="php-btn php-btn-secondary">📊 Результати (<?php echo $survey_count; ?>)</a>
                </div>
                
                <div class="php-stats">
                    <p>Дата: <?php echo date('d.m.Y'); ?> | Анкет заповнено: <strong><?php echo $survey_count; ?></strong></p>
                    <p><small>Усі дані зберігаються анонімно у папці <code>survey/</code></small></p>
                </div>
            </div>

            <section class="upcoming">
                <h2>Найближчі турніри</h2>
                <div class="tournaments">
                    <a class="tournament" href="https://www.hltv.org/events/8240/iem-krakw-2026" target="_blank" rel="noopener noreferrer">
                        <img class="tourn-img" src="images/iem.png" alt="IEM Kraków 2026">
                        <div class="tourn-label">IEM Kraków 2026</div>
                    </a>
                    <a class="tournament" href="https://www.hltv.org/events/8047/pgl-cluj-napoca-2026" target="_blank" rel="noopener noreferrer">
                        <img class="tourn-img" src="images/pgl.png" alt="PGL Cluj-Napoca 2026">
                        <div class="tourn-label">PGL Cluj‑Napoca 2026</div>
                    </a>
                    <a class="tournament" href="https://www.hltv.org/events/8301/iem-cologne-major-2026" target="_blank" rel="noopener noreferrer">
                        <img class="tourn-img" src="images/iem.png" alt="IEM Cologne Major 2026">
                        <div class="tourn-label">IEM Cologne Major 2026</div>
                    </a>
                </div>
            </section>
        </section>
    </div>

    <script>
        // Автозапуск анімацій через 2 секунди
        setTimeout(() => {
            const cards = document.querySelectorAll('.card');
            cards.forEach(c => {
                c.classList.add('running');
                c.style.animationPlayState = 'running';
            });
        }, 2000);
    </script>
</body>
</html>