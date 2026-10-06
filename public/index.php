<?php

require_once dirname(__DIR__) . '/config/config.php';

require_once dirname(__DIR__) . '/app/core/Router.php';

$router = new Router();

require_once dirname(__DIR__) . '/routes/web.php';

$router->dispatch();