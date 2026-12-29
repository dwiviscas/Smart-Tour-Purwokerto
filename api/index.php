<?php

// Pintu masuk untuk Vercel: semua request diteruskan ke public/index.php.
// SCRIPT_NAME diatur ke /index.php supaya alamat /api/... milik Laravel
// tidak terpotong menjadi /... (folder "api" ini khusus aturan Vercel).
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/../public/index.php';

require __DIR__.'/../public/index.php';
