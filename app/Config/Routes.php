<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

//navigate to the login page
$routes->get('login_page/', 'Auth::login_page');
//navigate to the registration page
$routes->get('registration_page/', 'Auth::registration_page');
// navigate login page to registration page
$routes->get('goToRegister/', 'Auth::goToRegister');

// store registration data
$routes->post('store/','Auth::store');


$routes->get('reporter/','Auth::reporter');
$routes->get('developer/','Auth::developer');
$routes->get('lead/','Auth::lead');

// get(login) -> to navigate login form
$routes->get('login/','Auth::lead');

// post(login) -> to navigate login form
$routes->post('login/','Auth::authenticate');

// destroy the session
$routes->get('logout/','Auth::logout');

// $routes->get('new_bug/','Auth::add_bug');




// -----------------------------REPORTER CONTROLLER ROUTES--------------------------
$routes->get('new_bug/','ReporterController::new_bug');
$routes->get('add_bug/','ReporterController::add_bug');



