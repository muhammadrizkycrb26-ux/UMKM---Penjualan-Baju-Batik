<?php
session_start();

// Generate random 4 karakter
$characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
$captcha_text = '';
for ($i = 0; $i < 4; $i++) {
    $captcha_text .= $characters[rand(0, strlen($characters) - 1)];
}

$_SESSION['captcha'] = $captcha_text;

// Buat gambar CAPTCHA
$width = 150;
$height = 50;
$image = imagecreatetruecolor($width, $height);

// Warna gradien
$bg_color = imagecolorallocate($image, 255, 255, 255);
$text_color = imagecolorallocate($image, 233, 69, 96);
$line_color = imagecolorallocate($image, 102, 126, 234);

// Background putih
imagefilledrectangle($image, 0, 0, $width, $height, $bg_color);

// Tambah garis acak
for ($i = 0; $i < 8; $i++) {
    imageline($image, 0, rand(0, $height), $width, rand(0, $height), $line_color);
}

// Tambah titik acak (noise)
for ($i = 0; $i < 100; $i++) {
    imagesetpixel($image, rand(0, $width), rand(0, $height), $text_color);
}

// Tulis teks dengan posisi acak
$font = 5;
$text_width = imagefontwidth($font) * strlen($captcha_text);
$x = ($width - $text_width) / 2 + rand(-5, 5);
$y = ($height - imagefontheight($font)) / 2 + rand(-3, 3);
imagestring($image, $font, $x, $y, $captcha_text, $text_color);

header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>