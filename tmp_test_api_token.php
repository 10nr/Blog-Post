<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::create('/api/token', 'POST', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'], json_encode(['email' => 'test@example.com', 'password' => 'password']));
$response = $kernel->handle($request);
echo "HTTP /api/token => " . $response->getStatusCode() . "\n";
echo $response->getContent() . "\n";
$kernel->terminate($request, $response);
