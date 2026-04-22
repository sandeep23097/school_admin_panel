<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller']   = 'dashboard';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

$route['login']  = 'auth/login';
$route['logout'] = 'auth/logout';

$route['tenants']                  = 'tenants/index';
$route['tenants/create']           = 'tenants/create';
$route['tenants/edit/(:num)']      = 'tenants/edit/$1';
$route['tenants/toggle/(:num)']    = 'tenants/toggle/$1';
$route['tenants/delete/(:num)']    = 'tenants/delete/$1';
$route['tenants/provision/(:num)'] = 'tenants/provision/$1';
