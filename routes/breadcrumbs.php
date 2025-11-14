<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Inicio
Breadcrumbs::for('welcome', function (BreadcrumbTrail $trail) {
    $trail->push('Inicio', route('welcome'));
});

// Ejemplo para página de productos
Breadcrumbs::for('productos.index', function (BreadcrumbTrail $trail) {
    $trail->parent('welcome');
    $trail->push('Productos', route('productos.index'));
});

// Ejemplo para un producto específico
Breadcrumbs::for('productos.show', function (BreadcrumbTrail $trail, $producto) {
    $trail->parent('productos.index');
    $trail->push($producto->nombre, route('productos.show', $producto));
});