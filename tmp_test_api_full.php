<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

function send($kernel, $method, $uri, $payload = null, $token = null) {
    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json',
    ];
    if ($token) {
        $server['HTTP_AUTHORIZATION'] = 'Bearer ' . $token;
    }
    $content = $payload ? json_encode($payload) : null;
    $request = Illuminate\Http\Request::create($uri, $method, [], [], [], array_change_key_case($server, CASE_UPPER), $content);
    $response = $kernel->handle($request);
    return $response;
}

$tokenResponse = send($kernel, 'POST', '/api/token', ['email' => 'test@example.com', 'password' => 'password']);
echo "HTTP /api/token => " . $tokenResponse->getStatusCode() . "\n";
echo $tokenResponse->getContent() . "\n\n";

$data = json_decode($tokenResponse->getContent(), true);
$token = $data['token'] ?? null;
if (! $token) {
    exit(1);
}

$postsResponse = send($kernel, 'GET', '/api/posts', null, $token);
echo "HTTP /api/posts => " . $postsResponse->getStatusCode() . "\n";
echo $postsResponse->getContent() . "\n\n";

$userResponse = send($kernel, 'GET', '/api/user', null, $token);
echo "HTTP /api/user => " . $userResponse->getStatusCode() . "\n";
echo $userResponse->getContent() . "\n\n";
