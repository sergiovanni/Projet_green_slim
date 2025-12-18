<?php

use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

// Configuration des répertoires
define('ROOT_PATH', __DIR__ . '/..');
define('APP_PATH', ROOT_PATH . '/app');

// Chargement de la base de données
require APP_PATH . '/db.php';

// Démarrage de la session
session_start();

// Création de l'application Slim
$app = AppFactory::create();

// Middleware
$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

// Routes
require APP_PATH . '/route.php';

// Lancement de l'application
$app->run();
