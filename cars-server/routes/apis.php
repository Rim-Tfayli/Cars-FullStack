<?php 

//array of routes - a mapping between routes and controller name and method!
$apis = [
    '/cars'         => ['controller' => 'CarController', 'method' => 'getAllCars'],
    '/car'         => ['controller' => 'CarController', 'method' => 'getCarByID'],
    '/car/insert' => ['controller' => 'CarController', 'method' => 'saveCar'],
    '/car/delete'  => ['controller' => 'CarController', 'method' => 'deleteCar'],
    '/users'         => ['controller' => 'UserController', 'method' => 'getUsers'],
    '/login'         => ['controller' => 'CarController', 'method' => 'login']

];
?>