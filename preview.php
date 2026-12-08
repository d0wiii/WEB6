<?php
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
$dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$jsonUrl = "{$scheme}://{$host}{$dir}/json.php";

$context = stream_context_create([
    'http' => [
        'method'  => 'GET',
        'timeout' => 1
    ]
]);

$jsonRaw = @file_get_contents($jsonUrl, false, $context);

if ($jsonRaw === false) {
    ob_start();
    include __DIR__ . '/json.php';
    $jsonRaw = ob_get_clean();
    // Повертаємо правильний HTML-заголовок, бо json.php встановив application/json
    header('Content-Type: text/html; charset=utf-8');
}

// Декодуємо JSON в асоціативний масив (true), щоб динамічно вивести будь-які ключі
$surveys = json_decode($jsonRaw, true);
if (!is_array($surveys)) {
    $surveys = [];
}

$columns = !empty($surveys) ? array_keys($surveys[0]) : [];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Перегляд анкет (JSON → HTML таблиця)</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top, #1b2735 0%, #090a0f 100%);
            color: #e2e8f0;
            min-height: 100vh;
            padding: 35px 15px;
        }
        .container {
            max-width: 1050px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
        }
        h1 {
            margin-top: 0;
            text-align: center;
            color: #4facfe;
            font-size: 26px;
        }
        .subtitle {
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 24px;
        }
        .actions {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 18px;
            margin: 0 6px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            background: rgba(79, 172, 254, 0.2);
            color: #64b5f6;
            border: 1px solid rgba(79, 172, 254, 0.4);
            transition: background 0.2s;
        }
        .btn:hover {
            background: rgba(79, 172, 254, 0.35);
        }
        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(15, 23, 42, 0.75);
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 14px;
        }
        th {
            background: rgba(30, 136, 229, 0.25);
            color: #64b5f6;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
        }
        tr:hover td {
            background: rgba(255, 255, 255, 0.04);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📋 Зведені результати опитування (REST JSON API)</h1>
    <p class="subtitle">Дані отримано зі скрипту <code>json.php</code> через <strong>file_get_contents()</strong> та декодовано <strong>json_decode()</strong></p>

    <div class="actions">
        <a href="survey.php" class="btn">← Повернутися до анкети</a>
        <a href="json.php" target="_blank" class="btn">📄 Відкрити сирий JSON (json.php)</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <?php if (empty($columns)): ?>
                        <th>Дані</th>
                    <?php else: ?>
                        <?php foreach ($columns as $colName): ?>
                            <th><?= htmlspecialchars((string)$colName) ?></th>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($surveys)): ?>
                    <tr>
                        <td style="text-align:center;">Поки що немає збережених анкет. Заповніть форму на сторінці <code>survey.php</code>.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($surveys as $row): ?>
                        <tr>
                            <?php foreach ($columns as $colName): ?>
                                <td><?= htmlspecialchars((string)($row[$colName] ?? '—')) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>