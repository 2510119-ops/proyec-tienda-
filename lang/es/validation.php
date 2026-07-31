<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'url' => 'El campo :attribute debe ser una URL válida.',
    'string' => 'El campo :attribute debe ser texto.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'boolean' => 'El campo :attribute debe ser verdadero o falso.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'unique' => 'El valor de :attribute ya está registrado.',
    'exists' => 'El valor seleccionado en :attribute no es válido.',
    'in' => 'El valor seleccionado en :attribute no es válido.',
    'lowercase' => 'El campo :attribute debe estar en minúsculas.',

    'min' => [
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        'array' => 'El campo :attribute debe tener al menos :min elementos.',
    ],

    'max' => [
        'numeric' => 'El campo :attribute no debe ser mayor que :max.',
        'string' => 'El campo :attribute no debe tener más de :max caracteres.',
        'array' => 'El campo :attribute no debe tener más de :max elementos.',
    ],

    /*
    | Nombres legibles: evitan mensajes como "El campo nombre_titular...".
    */
    'attributes' => [
        'name' => 'nombre',
        'brand' => 'marca',
        'price' => 'precio',
        'stock' => 'stock',
        'description' => 'descripción',
        'image_url' => 'URL de la imagen',
        'email' => 'correo electrónico',
        'password' => 'contraseña',
        'quantity' => 'cantidad',
        'product_id' => 'producto',
        'payment_method' => 'método de pago',
        'nombre_titular' => 'nombre del titular',
    ],
];
