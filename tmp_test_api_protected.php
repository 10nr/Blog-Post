<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
function call($kernel, $method, $uri, $token) {
    $server = ['REQUEST_METHOD' => $method, 'REQUEST_URI' => $uri, 'CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json', 'HTTP_AUTHORIZATION' => 'Bearer ' . $token];
    $request = Illuminate\Http\Request::create($uri, $method, [], [], [], array_change_key_case($server, CASE_UPPER));
    $response = $kernel->handle($request);
    echo "HTTP {$method} {$uri} => " . $response->getStatusCode() . "\n";
    echo $response->getContent() . "\n\n";
    $kernel->terminate($request, $response);
}
$token = '1|iEOETTxVIBuu8pVQ1WRESMyyjbVSwxGqyy5e2Nas6270146f';
call($kernel, 'GET', '/api/posts', $token);
call($kernel, 'GET', '/api/user', $token);
