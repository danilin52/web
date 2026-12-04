<?php
declare(strict_types=1);

session_start();

/**
 * Лабораторная работа №7 — динамическое изображение с проверочной строкой.
 * Рисует случайную строку посимвольно поверх noise.jpg и сохраняет её в сессии.
 */

$imagePath = __DIR__ . '/noise.jpg';
$image = @imagecreatefromjpeg($imagePath);

if (!$image) {
    $image = imagecreatetruecolor(300, 80);
    $bg = imagecolorallocate($image, 220, 220, 220);
    imagefill($image, 0, 0, $bg);
}

$width  = imagesx($image);
$height = imagesy($image);

// Собираем шрифты из папки fonts
$fonts = [];
$fontsDir = __DIR__ . '/fonts';
if (is_dir($fontsDir)) {
    foreach (scandir($fontsDir) ?: [] as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, ['ttf', 'otf'], true)) {
            $fonts[] = $fontsDir . '/' . $file;
        }
    }
}

// Случайная строка 5–6 символов: только те, что сложно перепутать
$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$length = random_int(5, 6);
$code = '';
$alphaLen = strlen($alphabet);
for ($i = 0; $i < $length; $i++) {
    $code .= $alphabet[random_int(0, $alphaLen - 1)];
}

$_SESSION['captcha_code'] = $code;
$_SESSION['captcha_token'] = isset($_GET['t']) ? (string)$_GET['t'] : '';
$_SESSION['captcha_shown'] = true;

$palette = [
    [0, 0, 0],
    [30, 30, 90],
    [110, 20, 20],
    [20, 80, 30],
    [90, 60, 0],
    [60, 20, 80],
];

// Шаг между символами ~40 пт, но так, чтобы строка помещалась
$step = 40;
$maxStep = ($width - 60) / max(1, $length - 1);
if ($maxStep < $step) {
    $step = max(28, (int)$maxStep);
}

$x = 20;
$baseY = (int)round($height * 0.68);
for ($i = 0, $n = strlen($code); $i < $n; $i++) {
    $char  = $code[$i];
    $size  = random_int(20, 28);
    $angle = random_int(-12, 12);
    $rgb   = $palette[array_rand($palette)];
    $color = imagecolorallocate($image, $rgb[0], $rgb[1], $rgb[2]);

    if ($fonts !== []) {
        $font = $fonts[array_rand($fonts)];
        imagettftext($image, $size, $angle, $x, $baseY + random_int(-2, 3), $color, $font, $char);
    } else {
        imagestring($image, 5, $x, $baseY - 12, $char, $color);
    }

    $x += $step;
}

header('Content-Type: image/jpeg');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

imagejpeg($image, null, 50);
imagedestroy($image);