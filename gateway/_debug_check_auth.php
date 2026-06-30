<?php
require __DIR__ . '/vendor/autoload.php';
if (class_exists('Dotenv\\Dotenv')) {
    \Dotenv\Dotenv::createImmutable(__DIR__)->safeLoad();
}
echo "AUTH_SERVICE_URL=" . (getenv('AUTH_SERVICE_URL') ?: '<empty>') . PHP_EOL;
echo "APP_URL=" . (getenv('APP_URL') ?: '<empty>') . PHP_EOL;
echo "AUTH_HOST=" . gethostbyname('auth-service') . PHP_EOL;
echo "PROJECT_HOST=" . gethostbyname('project-service') . PHP_EOL;
$socket = @fsockopen('auth-service', 8000, $errno, $errstr, 5);
echo "FSOCK=" . ($socket ? 'ok' : "fail ($errno $errstr)") . PHP_EOL;
if ($socket) fclose($socket);
try {
    $json = file_get_contents('http://auth-service:8000/api/login', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query(['email' => 'test@example.com', 'password' => 'password']),
            'timeout' => 5,
        ],
    ]));
    echo "HTTP_GET=" . ($json === false ? '<false>' : $json) . PHP_EOL;
} catch (Throwable $e) {
    echo "HTTP_GET_ERROR=" . $e->getMessage() . PHP_EOL;
}
