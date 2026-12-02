<?php

return [
    'between' => [
        'numeric' => 'El campo :attribute debe estar entre :min y :max.',
    ],
    'array' => 'El campo :attribute no es válido.',
    'boolean' => 'La opción elegida en :attribute no es válida.',
    'decimal' => 'El campo :attribute debe tener hasta :max decimales.',
    'exists' => 'La opción elegida en :attribute no es válida.',
    'image' => 'El archivo de :attribute debe ser una imagen.',
    'mimes' => 'La imagen debe ser JPG, PNG o WebP.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'unique' => 'Ya existe un registro con ese :attribute.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'email' => 'Ingresá un :attribute válido.',
    'in' => 'La opción elegida en :attribute no es válida.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'file' => 'La imagen debe pesar como máximo :max KB.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'min' => [
        'numeric' => 'El campo :attribute debe ser como mínimo :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'required' => 'Completá el campo :attribute.',
    'string' => 'El campo :attribute debe contener texto.',
    'attributes' => [
        'area' => 'área',
        'categoria_id' => 'categoría',
        'categoria_padre_id' => 'categoría padre',
        'descripcion' => 'descripción',
        'marca_id' => 'marca',
        'subcategoria_id' => 'subcategoría',
        'calificacion' => 'calificación',
        'email' => 'correo electrónico',
        'password' => 'contraseña',
        'telefono' => 'teléfono',
        'perfil_id' => 'perfil',
        'secciones' => 'secciones',
        'secciones.*' => 'sección',
    ],
];
