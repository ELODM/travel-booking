<?php

session_start();

require_once '../config/config.php';
require_once '../app/core/Database.php';
require_once '../app/core/Model.php';
require_once '../app/core/Controller.php';
require_once '../app/core/Router.php';
require_once '../app/core/Auth.php';

Auth::init();
Auth::checkTimeout();

$router = new Router();

$router->get('/', 'HomeController@index');
$router->get('/about', 'HomeController@about');
$router->get('/contact', 'HomeController@contact');
$router->get('/faq', 'HomeController@faq');

$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');

$router->get('/hotels', 'HotelController@index');
$router->get('/hotels/{id}', 'HotelController@show');
$router->get('/hotels/{id}/book', 'HotelController@bookPage');
$router->post('/hotels/{id}/check-availability', 'HotelController@checkAvailability');
$router->post('/hotels/{id}/confirm-booking', 'HotelController@confirmBooking');
$router->post('/hotels/{id}/process-payment', 'HotelController@processPayment');
$router->post('/hotels/{id}/book', 'HotelController@book');
$router->post('/hotels/{id}/review', 'HotelController@review');

$router->get('/flights', 'FlightController@index');
$router->get('/flights/{id}', 'FlightController@show');
$router->get('/flights/{id}/book', 'FlightController@bookPage');
$router->post('/flights/{id}/check-availability', 'FlightController@checkAvailability');
$router->post('/flights/{id}/confirm-booking', 'FlightController@confirmBooking');
$router->post('/flights/{id}/process-payment', 'FlightController@processPayment');
$router->post('/flights/{id}/book', 'FlightController@book');

$router->get('/activities', 'ActivityController@index');
$router->get('/activities/category/{category}', 'ActivityController@category');
$router->get('/activities/{id}', 'ActivityController@show');
$router->get('/activities/{id}/book', 'ActivityController@bookPage');
$router->post('/activities/{id}/check-availability', 'ActivityController@checkAvailability');
$router->post('/activities/{id}/confirm-booking', 'ActivityController@confirmBooking');
$router->post('/activities/{id}/process-payment', 'ActivityController@processPayment');
$router->post('/activities/{id}/book', 'ActivityController@book');
$router->post('/activities/{id}/review', 'ActivityController@review');

$router->get('/packages', 'PackageController@index');
$router->get('/packages/{id}', 'PackageController@show');
$router->get('/packages/{id}/book', 'PackageController@bookPage');
$router->post('/packages/{id}/check-availability', 'PackageController@checkAvailability');
$router->post('/packages/{id}/confirm-booking', 'PackageController@confirmBooking');
$router->post('/packages/{id}/process-payment', 'PackageController@processPayment');
$router->post('/packages/{id}/book', 'PackageController@book');

$router->get('/bookings', 'BookingController@index');
$router->get('/bookings/{id}', 'BookingController@show');
$router->post('/bookings/{id}/cancel', 'BookingController@cancel');

$router->get('/profile', 'UserController@profile');
$router->post('/profile/update', 'UserController@updateProfile');
$router->post('/profile/preferences', 'UserController@updatePreferences');
$router->post('/profile/password', 'UserController@changePassword');
$router->get('/rewards', 'UserController@rewards');
$router->post('/rewards/{id}/redeem', 'UserController@redeemReward');

$router->get('/admin', 'AdminController@index');
$router->get('/admin/users', 'AdminController@users');
$router->get('/admin/users/{id}', 'AdminController@editUser');
$router->post('/admin/users/{id}', 'AdminController@editUser');
$router->post('/admin/users/{id}/delete', 'AdminController@deleteUser');
$router->get('/admin/bookings', 'AdminController@bookings');
$router->post('/admin/bookings/{id}/status', 'AdminController@updateBookingStatus');
$router->get('/admin/loyalty', 'AdminController@loyalty');
$router->post('/admin/loyalty', 'AdminController@loyalty');
$router->get('/admin/hotels', 'AdminController@hotels');
$router->get('/admin/hotels/new', 'AdminController@editHotel');
$router->post('/admin/hotels/new', 'AdminController@editHotel');
$router->get('/admin/hotels/{id}/edit', 'AdminController@editHotel');
$router->post('/admin/hotels/{id}/edit', 'AdminController@editHotel');
$router->post('/admin/hotels/{id}/delete', 'AdminController@deleteHotel');

$router->dispatch();