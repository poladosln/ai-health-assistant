<?php
// Memeriksa pengaturan OpenAI tanpa menampilkan API key.

if (! is_file('.env')) {
    exit("File .env tidak ada. Jalankan dari folder project.\n");
}

$found = 0;
foreach (file('.env') as $number => $line) {
    if (stripos($line, 'OPENAI_API_KEY') === false) {
        continue;
    }
    $found++;
    $value = trim(explode('=', $line, 2)[1] ?? '', " \t\r\n\"'");
    echo '.env baris '.($number + 1).': panjang nilai '.strlen($value)
        .', diawali sk-: '.(str_starts_with($value, 'sk-') ? 'ya' : 'tidak')
        .', diawali #: '.(str_starts_with(ltrim($line), '#') ? 'ya' : 'tidak')."\n";
}
echo "Jumlah baris OPENAI_API_KEY di .env: $found\n";

$config = is_file('config/openai.php') ? file_get_contents('config/openai.php') : '';
echo "config/openai.php memakai env('OPENAI_API_KEY'): "
    .(preg_match('/env\(\s*[\'"]OPENAI_API_KEY[\'"]/', $config) ? 'ya' : 'TIDAK')."\n";

echo 'Cache config: '.(is_file('bootstrap/cache/config.php') ? 'ada' : 'tidak ada')."\n";
