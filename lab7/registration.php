<?php
declare(strict_types=1);

session_start();

/**
 * Лабораторная работа №7 — проверка строки с картинки.
 */

$message = '';
$messageType = '';

$token = bin2hex(random_bytes(8));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answer      = trim((string)($_POST['answer'] ?? ''));
    $postedToken = (string)($_POST['token'] ?? '');

    $code       = (string)($_SESSION['captcha_code'] ?? '');
    $savedToken = (string)($_SESSION['captcha_token'] ?? '');
    $shown      = (bool)($_SESSION['captcha_shown'] ?? false);

    if (!$shown || $savedToken === '' || $savedToken !== $postedToken) {
        $message = 'Похоже, показ изображений отключён в браузере. Включите загрузку картинок и обновите страницу.';
        $messageType = 'warn';
    } elseif ($code === '') {
        $message = 'Проверочная строка не найдена. Обновите страницу и попробуйте снова.';
        $messageType = 'error';
    } elseif ($answer === '') {
        $message = 'Введите строку, изображённую на картинке.';
        $messageType = 'error';
    } elseif (strcasecmp($answer, $code) === 0) {
        $message = 'Проверка пройдена: строка введена верно.';
        $messageType = 'success';
    } else {
        $message = 'Неверно: строка не совпадает с изображённой на картинке.';
        $messageType = 'error';
    }

    unset($_SESSION['captcha_code'], $_SESSION['captcha_token'], $_SESSION['captcha_shown']);
} else {
    unset($_SESSION['captcha_code'], $_SESSION['captcha_token'], $_SESSION['captcha_shown']);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Регистрация</title>
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; background: #f4f6fb;
               color: #111827; margin: 0; padding: 40px 20px; }
        .wrap { max-width: 520px; margin: 0 auto; background: #fff;
                border: 1px solid #e5e7eb; border-radius: 14px; padding: 32px;
                box-shadow: 0 10px 30px rgba(15,23,42,0.08); }
        h1 { font-size: 24px; margin: 0 0 20px; }
        .captcha { text-align: center; margin-bottom: 16px; }
        .captcha img { border: 1px solid #e5e7eb; border-radius: 10px; display: block; margin: 0 auto; }
        label { display: block; font-size: 14px; color: #374151; margin-bottom: 6px; }
        input[type="text"] { width: 100%; box-sizing: border-box; padding: 10px 12px;
                             border: 1px solid #d1d5db; border-radius: 8px; font-size: 16px;
                             letter-spacing: 2px; text-transform: uppercase; }
        button { margin-top: 16px; width: 100%; padding: 11px 16px; border: 0;
                 border-radius: 8px; background: #3b5bdb; color: #fff; font-size: 15px;
                 cursor: pointer; }
        button:hover { background: #2f4bc0; }
        .msg { margin-top: 20px; padding: 12px 16px; border-radius: 10px; font-size: 14px; }
        .msg.success { background: #ecfdf3; border: 1px solid #b7ebc9; color: #05603a; }
        .msg.error   { background: #fef3f2; border: 1px solid #fecdca; color: #b42318; }
        .msg.warn    { background: #fffaeb; border: 1px solid #fedf89; color: #b54708; }
        .foot { margin-top: 24px; font-size: 14px; }
        a { color: #3b5bdb; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Регистрация</h1>
    <form action="" method="post">
        <div class="captcha">
            <img src="noise-picture.php?t=<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
                 alt="Проверочная картинка со строкой" width="210" height="39">
        </div>
        <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
        <label for="answer">Введите строку, изображённую на картинке</label>
        <input type="text" id="answer" name="answer" size="6" maxlength="6"
               autocomplete="off" spellcheck="false">
        <button type="submit">Подтвердить</button>
    </form>

    <?php if ($message !== ''): ?>
        <div class="msg <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <p class="foot"><a href="../">&larr; Все лабораторные работы</a></p>
</div>
</body>
</html>