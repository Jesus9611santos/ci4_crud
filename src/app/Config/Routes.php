<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// 1. Ver el listado de productos
$routes->get('productos', 'Productos::index');

// 2. MUESTRA EL FORMULARIO (Esta es la que te está faltando en GET)
$routes->get('productos/crear', 'Productos::crear');

// 3. PROCESA EL FORMULARIO (Esta solo reacciona cuando el formulario hace POST)
$routes->post('productos/guardar', 'Productos::guardar');

// 4. Muestra el formulario de edición con los datos cargados
$routes->get('productos/editar/(:num)', 'Productos::editar/$1');

// 5. Procesa la actualización en la base de datos
$routes->post('productos/actualizar/(:num)', 'Productos::actualizar/$1');

// 6. Eliminar el producto
$routes->get('productos/eliminar/(:num)', 'Productos::eliminar/$1');