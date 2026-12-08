<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$result = [];

// 1. Беремо всі записи і всі реальні колонки з бази SQLite
$dbFile = __DIR__ . '/space_survey.sqlite';
if (file_exists($dbFile)) {
    try {
        $pdo = new PDO('sqlite:' . $dbFile);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->query("SELECT * FROM responses ORDER BY id ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $row) {
            // Беремо весь рядок із бази як є — з усіма реальними назвами полів і відповідями
            $cleanRow = [];
            foreach ($row as $key => $value) {
                $cleanRow[$key] = ($value !== null && $value !== '') ? $value : '—';
            }
            $result[] = $cleanRow;
        }
    } catch (Throwable $e) {
        // Резервний перехід до файлів, якщо БД недоступна
    }
}

// 2. Якщо база порожня — парсимо файли з папки survey/
if (empty($result)) {
    $surveyDir = __DIR__ . '/survey';
    if (is_dir($surveyDir)) {
        $files = glob($surveyDir . '/*.{json,txt}', GLOB_BRACE);
        sort($files);

        foreach ($files as $filePath) {
            $parsed = json_decode(file_get_contents($filePath), true);
            if (is_array($parsed)) {
                $result[] = $parsed;
            }
        }
    }
}

echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);