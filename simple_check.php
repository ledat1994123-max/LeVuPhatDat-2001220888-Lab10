<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== DATABASE CHECK ===" . PHP_EOL;
echo "Total records: " . App\Models\TinTuc::count() . PHP_EOL;
echo PHP_EOL;

echo "List of articles:" . PHP_EOL;
$articles = App\Models\TinTuc::all();
foreach ($articles as $article) {
    echo "ID: " . $article->id . PHP_EOL;
    echo "Title: " . $article->tieude . PHP_EOL;
    echo "Summary: " . substr($article->tomtat, 0, 50) . "..." . PHP_EOL;
    echo "Date: " . $article->ngaydang . PHP_EOL;
    echo "Created: " . $article->created_at . PHP_EOL;
    echo "------------------------" . PHP_EOL;
}

echo PHP_EOL . "=== END CHECK ===" . PHP_EOL;