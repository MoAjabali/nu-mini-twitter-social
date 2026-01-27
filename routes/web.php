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

// comment Routes
$router->get('comments', "CommentController@index");
$router->post('store_comment', "CommentController@store");
$router->post('delete_comment', "CommentController@delete");
$router->post('update_comment', "CommentController@update");

// Follow Routes
$router->get('follow', 'FollowController@follow');
$router->get('unfollow', 'FollowController@unFollow');
$router->get('followers', 'FollowController@followers');
$router->get('following', 'FollowController@following');

return $router;