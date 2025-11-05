<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

$app = \Src\App::new();
exit($app->run());