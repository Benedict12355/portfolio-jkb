<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('projects', 'Pages::projects');
$routes->get('school', 'Pages::school');
$routes->get('developers', 'Pages::developers');
$routes->get('contact', 'Pages::contact');
$routes->post('contact/submit', 'Pages::contactSubmit');