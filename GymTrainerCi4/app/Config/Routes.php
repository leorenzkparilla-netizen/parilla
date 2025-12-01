<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==============================
// Default Route
// ==============================
$routes->get('/', 'AuthController::login');

// ==============================
// Authentication Routes
// ==============================
$routes->get('login', 'AuthController::login');
$routes->post('login/attempt', 'AuthController::attempt');
$routes->get('logout', 'AuthController::logout');

$routes->get('register', 'AuthController::register');
$routes->post('register/store', 'AuthController::store');

$routes->get('admin-login', 'AuthController::adminLogin');
$routes->post('admin-login/attempt', 'AuthController::adminAttempt');

// ==============================
// Maintenance Route (for users)
// ==============================
$routes->get('maintenance', function () {
    return view('maintenance');
});

// ==============================
// User / Customer Pages
// ==============================
// These routes will be affected by Maintenance Mode
$routes->group('', ['filter' => 'systemstatus'], function($routes) {
    $routes->get('home', 'TrainerBookingController::index', ['filter' => 'authUser']);
    $routes->get('user/home', 'UserController::home', ['filter' => 'authUser']);
    $routes->post('user/booking', 'TrainerBookingController::bookWorkout', ['filter' => 'authUser']);
    $routes->post('booking/check', 'TrainerBookingController::checkAvailability', ['filter' => 'authUser']);
    $routes->post('user/bookWorkout', 'UserController::bookWorkout');
    $routes->get('user/my-bookings', 'UserController::myBookings');
    $routes->post('user/deleteBooking/(:num)', 'UserController::deleteBooking/$1', ['filter' => 'authUser']);

});

// ==============================
// Admin Routes (not affected by maintenance)
// ==============================
$routes->group('admin', ['namespace' => 'App\Controllers', 'filter' => 'authAdmin'], function($routes) {

    // Dashboard
    $routes->get('/', 'AdminController::index');

    // Trainers CRUD
    $routes->get('trainers', 'AdminController::trainers');
    $routes->get('trainers/create', 'AdminController::trainerCreate');
    $routes->post('trainers/store', 'AdminController::trainerStore');
    $routes->get('trainers/edit/(:num)', 'AdminController::trainerEdit/$1');
    $routes->post('trainers/update/(:num)', 'AdminController::trainerUpdate/$1');
    $routes->get('trainers/delete/(:num)', 'AdminController::trainerDelete/$1');

    // Workouts CRUD
    $routes->get('workouts', 'AdminController::workouts');
    $routes->get('workouts/create', 'AdminController::workoutCreate');
    $routes->post('workouts/store', 'AdminController::workoutStore');
    $routes->get('workouts/edit/(:num)', 'AdminController::workoutEdit/$1');
    $routes->post('workouts/update/(:num)', 'AdminController::workoutUpdate/$1');
    $routes->get('workouts/delete/(:num)', 'AdminController::workoutDelete/$1');

    // Bookings Management
    $routes->get('bookings', 'AdminController::bookings');
    $routes->post('bookings/update-status/(:num)', 'AdminController::bookingUpdateStatus/$1');

    // System Maintenance Toggle (AJAX)
$routes->get('toggle-system', 'AdminController::toggleSystemStatus');
$routes->get('clear-logs', 'AdminController::clearLogs');

});
