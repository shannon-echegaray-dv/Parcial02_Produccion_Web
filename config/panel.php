<?php

return [
    'secciones' => [
        'home' => 'Inicio',
        'products' => 'Productos',
        'categories' => 'Categorías',
        'brands' => 'Marcas',
        'comments' => 'Comentarios',
        'users' => 'Usuarios',
        'profiles' => 'Perfiles',
    ],
    // Datos de ejemplo: los perfiles solo definen a qué secciones del panel se accede (sin persistencia).
    'perfiles' => [
        1 => ['nombre' => 'Administrador', 'activo' => true, 'secciones' => ['products', 'categories', 'brands', 'comments', 'users', 'profiles']],
        2 => ['nombre' => 'Catálogo', 'activo' => true, 'secciones' => ['products', 'categories', 'brands']],
        3 => ['nombre' => 'Moderador', 'activo' => true, 'secciones' => ['comments']],
        4 => ['nombre' => 'Invitado', 'activo' => false, 'secciones' => []],
    ],
    'rutas_panel' => [
        'home' => 'admin.dashboard',
        'products' => 'admin.productos.index',
        'categories' => 'admin.categorias.index',
        'brands' => 'admin.marcas.index',
        'comments' => 'admin.comentarios.index',
        'users' => 'admin.usuarios.index',
        'profiles' => 'admin.perfiles.index',
    ],
];
