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


// $routes->get('reporter/','Auth::reporter');
// $routes->get('developer/','Auth::developer');
// $routes->get('lead/','Auth::lead');

// get(login) -> to navigate login form
$routes->get('login/','Auth::lead');

// post(login) -> to navigate login form
$routes->post('login/','Auth::authenticate');

// destroy the session
$routes->get('logout/','Auth::logout');

// $routes->get('new_bug/','Auth::add_bug');
// -----------------------------REPORTER CONTROLLER ROUTES--------------------------

$routes->get('new_bug/','ReporterController::new_bug');
$routes->post('add_bug/','ReporterController::add_bug');
// $routes->get('reporter_data','ReporterController::reporter_data');

// to show reporter dashboard with store data
$routes->get('reporter/','ReporterController::reporter_data');


// -----------------------------DEVELOPER CONTROLLER ROUTES--------------------------

// $routes->get('developer_data/','DeveloperController::developer_data');
// to show developer dashboard with store data
$routes->get('developer/','DeveloperController::developer_data');
$routes->get('developer/edit/(:alphanum)','DeveloperController::developer_edit/$1');
$routes->post('developer/update/(:alphanum)','DeveloperController::developer_update/$1');

// -----------------------------LEAD CONTROLLER ROUTES--------------------------

// to show developer dashboard with store data
$routes->get('lead_data/','LeadController::lead_data');
$routes->get('lead/','LeadController::lead_data');
$routes->get('lead/edit/(:alphanum)','LeadController::lead_edit/$1');
$routes->post('lead/update/(:alphanum)','LeadController::lead_update/$1');
$routes->get('reopen/','LeadController::reopen');

$routes->get('lead/reopen/(:alphanum)', 'LeadController::reopen_form/$1');
$routes->post('lead/reopen_submit/(:alphanum)', 'LeadController::reopen_submit/$1');

// Google OAuth Routes
$routes->get('auth/google', 'Auth::googleLogin');
$routes->get('auth/google/callback', 'Auth::googleCallback');

// RESET PASSWORD
$routes->get('resetpassword/','Auth::resetpassword');
$routes->post('resetpasswordStore/','Auth::resetpasswordStore');



