<?php

// Titik masuk Vercel (runtime vercel-php): semua request non-statis diteruskan ke Laravel.
//
// Di Vercel hanya /tmp yang bisa ditulis, jadi sebelum Laravel jalan:
// - folder storage dipindah ke /tmp (log, cache, view terkompilasi),
// - database konten disalin ke /tmp agar SQLite bisa membuka file journal-nya.

$tmp = rtrim(sys_get_temp_dir(), '/\\').'/aptrg';

$setEnv = static function (string $key, string $value): void {
    putenv("$key=$value");
    $_ENV[$key] = $_SERVER[$key] = $value;
};

foreach (['framework/cache/data', 'framework/views', 'logs'] as $dir) {
    if (! is_dir("$tmp/storage/$dir")) {
        @mkdir("$tmp/storage/$dir", 0777, true);
    }
}
$setEnv('LARAVEL_STORAGE_PATH', "$tmp/storage");

if (getenv('DB_DATABASE') === false) {
    $database = "$tmp/database.sqlite";

    if (! is_file($database)) {
        // Salin ke file sementara lalu rename, supaya request lain tidak membaca salinan setengah jadi.
        $partial = "$database.".getmypid().'.part';
        copy(__DIR__.'/../database/database.sqlite', $partial);
        rename($partial, $database);
    }

    $setEnv('DB_DATABASE', $database);
}

require __DIR__.'/../public/index.php';
