<?php

return [
    'required' => 'The :attribute field is required.',
    'email' => 'The :attribute must be a valid email address.',
    'string' => 'The :attribute must be a string.',
    'date' => 'The :attribute must be a valid date.',
    'before' => 'The :attribute must be a date before :date.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'unique' => 'The :attribute has already been taken.',
    'image' => 'The :attribute must be an image.',
    'mimes' => 'The :attribute must be a file of type: :values.',
    'max' => [
        'string' => 'The :attribute may not be greater than :max characters.',
        'file' => 'The :attribute may not be greater than :max kilobytes.',
    ],
    'min' => [
        'string' => 'The :attribute must be at least :min characters.',
    ],
    'dimensions' => 'The :attribute has invalid image dimensions.',
    'in' => 'The selected :attribute is invalid.',
    'attributes' => [
        'name' => 'name',
        'email' => 'email',
        'full_name' => 'full name',
        'phone' => 'phone number',
        'birth_date' => 'birth date',
        'gender' => 'gender',
        'bio' => 'bio',
        'current_password' => 'current password',
        'new_password' => 'new password',
    ],
];
