<?php

return [
    'required' => 'El  :attribute es obligatorio.',
    'email' => 'El :attribute debe ser un correo electrónico válido.',
    'min' => [
         'string' => 'La :attribute debe tener al menos :min caracteres.',
    ],
    'max' => [
         'string' => 'La :attribute no debe superar los :max caracteres.',
    ],
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'unique' => 'El :attribute ya ha sido registrado.',

    // Puedes seguir agregando más mensajes según necesites...

    'attributes' => [
        'name' => 'nombre',
        'email' => 'correo electrónico',
        'password' => 'contraseña',
        'password_confirmation' => 'confirmación de contraseña',
    ],
];
