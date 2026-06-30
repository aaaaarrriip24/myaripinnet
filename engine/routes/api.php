<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Authenticated API routes (loaded inside the 'auth' group)
|--------------------------------------------------------------------------
*/

$router->get('/dashboard/stats', 'DashboardController@stats');
$router->get('/dashboard/revenue-series', 'DashboardController@revenueSeries');

// --- Routers & Packages: readable by any authenticated user ---
$router->get('/routers', 'RouterController@index');
$router->get('/routers/{id}', 'RouterController@show');
$router->post('/routers/{id}/test', 'RouterController@test');
$router->get('/routers/{id}/profiles', 'RouterController@profiles');
$router->get('/routers/{id}/active', 'RouterController@active');
$router->get('/packages', 'PackageController@index');
$router->get('/packages/{id}', 'PackageController@show');

// --- Routers & Packages: writes restricted to admins ---
$router->group(['middleware' => 'role:admin'], function () use ($router) {
    $router->post('/routers', 'RouterController@store');
    $router->put('/routers/{id}', 'RouterController@update');
    $router->delete('/routers/{id}', 'RouterController@destroy');

    $router->post('/packages', 'PackageController@store');
    $router->put('/packages/{id}', 'PackageController@update');
    $router->delete('/packages/{id}', 'PackageController@destroy');
});

// --- Customers ---
$router->get('/customers', 'CustomerController@index');
$router->get('/customers/{id}', 'CustomerController@show');
$router->post('/customers', 'CustomerController@store');
$router->put('/customers/{id}', 'CustomerController@update');
$router->delete('/customers/{id}', 'CustomerController@destroy');
$router->post('/customers/{id}/provision', 'CustomerController@provision');
$router->post('/customers/{id}/isolate', 'CustomerController@isolate');
$router->post('/customers/{id}/activate', 'CustomerController@activate');

// --- Invoices ---
$router->get('/invoices', 'InvoiceController@index');
$router->get('/invoices/{id}', 'InvoiceController@show');
$router->post('/invoices', 'InvoiceController@store');
$router->post('/invoices/{id}/cancel', 'InvoiceController@cancel');
$router->post('/invoices/{id}/pay-link', 'InvoiceController@payLink');

// --- Payments ---
$router->get('/payments', 'PaymentController@index');
$router->get('/payments/{id}', 'PaymentController@show');
$router->post('/payments', 'PaymentController@store');

// --- Settings & Logs ---
$router->get('/settings', 'SettingController@index');
$router->get('/logs/mikrotik', 'LogController@mikrotik');
$router->get('/logs/notifications', 'LogController@notifications');
$router->get('/logs/activity', 'LogController@activities');

$router->group(['middleware' => 'role:admin'], function () use ($router) {
    $router->put('/settings', 'SettingController@update');
});
