<?php

// API用
$app->get('/api/users', App\Controllers\UserController::class . ':index');
$app->get('/api/users/{id}', App\Controllers\UserController::class . ':show');

// フロント用
$app->get('/[{path:.*}]', function ($request, $response) {
    $indexFile = __DIR__ . '/../../public/index.html';

    // index.htmlがなければ404
    if (!file_exists($indexFile)) {
        $response->getBody()->write("index.html not found");
        return $response->withStatus(404);
    }

    $response->getBody()->write(file_get_contents($indexFile));
    return $response;
});
