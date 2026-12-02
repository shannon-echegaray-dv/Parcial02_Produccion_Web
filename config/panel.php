<?php

return [
    'usuarios' => [
        [
            'id' => 1,
            'name' => 'Administrador',
            'email' => 'admin@cityfarmac.com',
            'profile' => 'Administrador',
            'active' => true,
        ],
    ],
    'perfiles' => [
        [
            'id' => 1,
            'name' => 'Administrador',
            'sections' => ['home', 'products', 'categories', 'brands', 'comments', 'users', 'profiles'],
            'active' => true,
        ],
        [
            'id' => 2,
            'name' => 'Operador',
            'sections' => ['products', 'categories', 'brands', 'comments'],
            'active' => true,
        ],
    ],
    'secciones' => [
        'home' => 'Inicio',
        'products' => 'Productos',
        'categories' => 'Categorías',
        'brands' => 'Marcas',
        'comments' => 'Comentarios',
        'users' => 'Usuarios',
        'profiles' => 'Perfiles',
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
