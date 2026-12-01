<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'max' => [
        'string' => 'El campo :attribute no debe tener más de :max caracteres.',
    ],
    'digits' => 'El campo :attribute debe tener :digits dígitos.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'unique' => 'El :attribute ya está registrado.',
    'exists' => 'El :attribute seleccionado no es válido.',
    'in' => 'El :attribute seleccionado no es válido.',
    'date' => 'El campo :attribute debe ser una fecha válida.',
    'after_or_equal' => 'El campo :attribute debe ser hoy o una fecha posterior.',
    'before_or_equal' => 'El campo :attribute no puede ser una fecha futura.',

    'attributes' => [
        'mascota_id' => 'mascota',
        'user_id' => 'propietario',
        'fecha_nacimiento' => 'fecha de nacimiento',
        'diagnostico' => 'diagnóstico',
        'telefono' => 'teléfono',
        'dni' => 'DNI',
    ],
];
