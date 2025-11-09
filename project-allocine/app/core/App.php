<?php

require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../entities/FilmEntity.php';
require_once __DIR__ . '/../models/FilmModel.php';

$filmModel = new FilmModel();

// Routes
$router = new Router();

$router->add('/', 'FilmController', 'list');
$router->add('/films', 'FilmController', 'list');
$router->add('/film/create', 'FilmController', 'create');
$router->add('/film/{id}', 'FilmController', 'detail');
$router->add('/film/edit/{id}', 'FilmController', 'edit');
$router->add('/film/delete/{id}', 'FilmController', 'delete');
$router->add('/film/search', 'FilmController', 'search');
$router->add('/diffusion/create/{film_id}', 'DiffusionController', 'create');
$router->add('/diffusion/delete/{id}', 'DiffusionController', 'delete');

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = str_replace('/app', '', $url);

$router->dispatch($url);
