<?php
declare(strict_types=1);

require_once __DIR__ . '/NumbersSquared.class.php';

$obj = new NumbersSquared(3, 7);
$lines = [];

foreach ($obj as $num => $square) {
    $lines[] = "Квадрат числа $num = $square";
}

$code = <<<'CODE'
$obj = new NumbersSquared(3, 7);
foreach ($obj as $num => $square) {
    echo "Квадрат числа $num = $square\n";
}
CODE;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NumbersSquared — итератор квадратов</title>
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; background: #f4f6fb;
               color: #111827; margin: 0; padding: 40px 20px; }
        .wrap { max-width: 860px; margin: 0 auto; background: #fff;
                border: 1px solid #e5e7eb; border-radius: 14px; padding: 32px;
                box-shadow: 0 10px 30px rgba(15,23,42,0.08); }
        h1 { font-size: 24px; margin: 0 0 6px; }
        h2 { font-size: 18px; margin: 28px 0 12px; }
        p.sub { color: #6b7280; margin: 0 0 8px; font-size: 14px; }
        a { color: #3b5bdb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        pre { background: #0f172a; color: #e2e8f0; padding: 18px;
              border-radius: 10px; overflow-x: auto; font-size: 14px; }
        .result { background: #f8faff; border: 1px solid #e5e7eb;
                  border-left: 4px solid #3b5bdb; border-radius: 10px;
                  padding: 18px; font-size: 15px; }
        .diagram { margin-top: 14px; padding: 14px; border: 1px solid #e5e7eb;
                   border-radius: 10px; background: #fbfcff; }
        .diagram img { display: block; max-width: 100%; margin: 0 auto; }
        .footer { margin-top: 32px; padding-top: 16px;
                  border-top: 1px solid #e5e7eb; font-size: 14px; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>NumbersSquared — итератор квадратов</h1>
    <p class="sub">Лабораторная работа №4 — Standard PHP Library, интерфейс Iterator</p>

    <h2>Код</h2>
    <pre><?= htmlspecialchars($code, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre>

    <h2>Результат</h2>
    <div class="result">
        <pre style="background:none;color:#111827;padding:0;margin:0"><?= htmlspecialchars(implode("\n", $lines), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre>
    </div>

    <h2>Диаграмма классов</h2>
    <div class="diagram">
        <a href="diagrams/numberssquared.svg">
            <img src="diagrams/numberssquared.svg" alt="Диаграмма классов NumbersSquared и Iterator">
        </a>
    </div>

    <p class="footer">
        <a href="./">&larr; Лабораторная работа №4</a> &nbsp;|&nbsp;
        <a href="../">Все лабораторные</a>
    </p>
</div>
</body>
</html>
