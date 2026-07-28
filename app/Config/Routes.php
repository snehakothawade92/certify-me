<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file if it exists.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('VerificationController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// Public Verification Portal Routes
$routes->get('/', 'VerificationController::index');
$routes->get('verify', 'VerificationController::search');
$routes->get('verify/(:segment)', 'VerificationController::verify/$1');
$routes->post('api/verify', 'VerificationController::apiVerify');

// Authentication Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

// Certificate Viewing, Dynamic QR & Print Routes
$routes->get('certificate/view/(:segment)', 'CertificateController::view/$1');
$routes->get('certificate/print/(:segment)', 'CertificateController::print/$1');
$routes->get('certificate/qr/(:segment)', 'CertificateController::qr/$1');

// Admin Panel Routes (Protected by AdminFilter)
$routes->group('admin', ['filter' => \App\Filters\AdminFilter::class], function ($routes) {
    $routes->get('/', 'AdminController::dashboard');
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('certificates', 'AdminController::certificates');
    $routes->get('create', 'CertificateController::createForm');
    $routes->post('create', 'CertificateController::storeSingle');
    $routes->get('bulk', 'BulkIssuanceController::uploadForm');
    $routes->post('bulk', 'BulkIssuanceController::processCsv');
    $routes->get('sample-csv', 'BulkIssuanceController::downloadSampleCsv');
    $routes->post('revoke/(:segment)', 'AdminController::revoke/$1');
    $routes->post('reactivate/(:segment)', 'AdminController::reactivate/$1');
});
