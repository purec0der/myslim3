<?php
require __DIR__ . '/../vendor/autoload.php';

use DI\Container;
use Slim\Factory\AppFactory;

require __DIR__ . '/../config/database.php';

// PHP-DIのコンテナを使う
$container = new Container();
AppFactory::setContainer($container);

$app = AppFactory::create();

// CORS
$app->add(function ($request, $handler) {
  $response = $handler->handle($request);
  return $response
      ->withHeader('Access-Control-Allow-Origin', '*')
      ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization')
      ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
});

$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

// ルート読み込み
require __DIR__ . '/../src/routes/web.php';

$app->run();