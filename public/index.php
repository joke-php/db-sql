<?php

declare(strict_types=1);

/** @var Application $app */

use Vasoft\Joke\Application\Application;

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->handle($app->createRequestFromGlobals());
