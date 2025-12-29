<?php
// functions.php
require_once 'config.php';

/**
 * Зберігає результати анкети у файл
 */
function saveSurvey($data) {
    $timestamp = date('Y-m-d_H-i-s');
    $filename = SURVEY_DIR . "survey_{$timestamp}.txt";
    
    $content = "=== АНКЕТА ВБОЛІВАЛЬНИКА NAVI CS2 ===\n";
    $content .= "Дата заповнення: " . date('d.m.Y H:i:s') . "\n";
    $content .= "Ім'я: " . $data['name'] . "\n";
    $content .= "Email: " . $data['email'] . "\n";
    $content .= "----------------------------------------\n";
    $content .= "1. Улюблений гравець: " . $data['q1'] . "\n";
    $content .= "2. Стаж вболівання: " . $data['q2'] . "\n";
    $content .= "3. Найкращий момент: " . $data['q3'] . "\n";
    $content .= "4. Задоволеність командою: " . $data['q4'] . "\n";
    $content .= "5. Що покращити: " . $data['q5'] . "\n";
    $content .= "========================================\n";
    
    return file_put_contents($filename, $content) !== false;
}

/**
 * Отримує всі анкети з папки
 */
function getSurveys() {
    $files = glob(SURVEY_DIR . 'survey_*.txt');
    $results = [];
    
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $results[] = [
            'file' => basename($file),
            'content' => $content,
            'date' => date('d.m.Y H:i:s', filemtime($file))
        ];
    }
    
    // Сортування за датою (новіші перші)
    usort($results, function($a, $b) {
        return filemtime(SURVEY_DIR . $b['file']) - filemtime(SURVEY_DIR . $a['file']);
    });
    
    return $results;
}
?>