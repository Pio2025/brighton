<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('term/', 'Term::index');
$routes->get('privacy/', 'Privacy::index');
$routes->get('about/', 'About::index');
$routes->get('services/', 'Services::index');
$routes->get('contact/', 'Contact::index');
$routes->post('contact/send', 'Contact::send');
$routes->get('contact', 'Contact::index');
$routes->post('contact/send', 'Contact::send');
$routes->get('pages/boutique', 'Pages::boutique');
$routes->get('pages/', 'Pages::index');
$routes->get('portfolio/', 'Pages::portfolio');
$routes->get('services/', 'Pages::services');
$routes->get('team/', 'Pages::team');


$routes->get('qr-generator', 'QrGenerator::index');
$routes->post('qr-generator/generate', 'QrGenerator::generate');
$routes->get('qr-generator/download', 'QrGenerator::download');
