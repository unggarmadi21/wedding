<?php
$host = 'db';
$port = 3306;
$user = 'root';
$pass = 'root';
$db = 'wedding';

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$db}";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "connected\n";
    $stmt = $pdo->query('select now() as t');
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    print_r($r);
} catch (Exception $e) {
    echo 'error: ' . $e->getMessage() . "\n";
}

echo "\nTrying host via docker gateway 172.20.0.1:3307\n";
try {
    $dsn = "mysql:host=172.20.0.1;port=3307;dbname={$db}";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "connected via gateway\n";
    $stmt = $pdo->query('select now() as t');
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    print_r($r);
} catch (Exception $e) {
    echo 'gateway error: ' . $e->getMessage() . "\n";
}
