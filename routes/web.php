<?php
// routes/web.php
use App\Core\Router;

$router = new Router();

// Auth Routes
$router->get('login', 'AuthController@login');
$router->post('login', 'AuthController@login'); // Handle POST login
$router->get('register', 'AuthController@register');
$router->post('register', 'AuthController@register'); // Handle POST register
$router->get('logout', 'AuthController@logout');

// Post Routes
$router->get('/', 'PostController@index');
$router->post('store_post', 'PostController@store');
$router->get('like_post', 'PostController@like');
$router->post('update_post', 'PostController@update');
$router->post('delete_post', 'PostController@delete');

// Profile Routes
$router->get('profile', 'ProfileController@index');
$router->get('profile/edit', 'ProfileController@edit');
$router->post('profile/update', 'ProfileController@update');

return $router;