<?php
header('Content-Type: application/json; charset=utf-8');

// Функція для парсингу текстових файлів анкет
function parseSurveyFiles($surveyDir) {
    $surveys = array();
    
    if (!is_dir($surveyDir)) {
        return $surveys;
    }
    
    $files = scandir($surveyDir);
    
    foreach ($files as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) === 'txt') {
            $filePath = $surveyDir . DIRECTORY_SEPARATOR . $file;
            $content = file_get_contents($filePath);
            
            // Парсинг вмісту файлу
            $survey = parseSurveyContent($content);
            if ($survey) {
                $surveys[] = $survey;
            }
        }
    }
    
    return $surveys;
}

// Функція для парсингу вмісту однієї анкети
function parseSurveyContent($content) {
    $survey = array();
    $lines = explode("\n", $content);
    $questions = array();
    
    foreach ($lines as $line) {
        $line = trim($line);
        
        // Отримання імені
        if (strpos($line, "Ім'я:") === 0) {
            $survey['name'] = trim(substr($line, strlen("Ім'я:")));
        }
        
        // Отримання email
        if (strpos($line, 'Email:') === 0) {
            $survey['email'] = trim(substr($line, strlen('Email:')));
        }
        
        // Парсинг питань та відповідей
        if (preg_match('/^(\d+)\.\s+(.+):\s+(.+)$/', $line, $matches)) {
            $questionNumber = $matches[1];
            $questionText = $matches[2];
            $answer = $matches[3];
            
            $questions[$questionNumber] = array(
                'question' => $questionText,
                'answer' => $answer
            );
        }
    }
    
    // Перевірка, чи знайдені необхідні дані
    if (!empty($survey['name']) && !empty($survey['email']) && !empty($questions)) {
        $survey['answers'] = $questions;
        return $survey;
    }
    
    return null;
}

// Отримання всіх анкет
$surveyDir = __DIR__ . DIRECTORY_SEPARATOR . 'survey';
$allSurveys = parseSurveyFiles($surveyDir);

// Висновок JSON
echo json_encode($allSurveys, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
