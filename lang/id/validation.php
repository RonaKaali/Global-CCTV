<?php

return [
    'required' => ':attribute wajib diisi.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'string' => ':attribute harus berupa teks.',
    'date' => ':attribute harus berupa tanggal yang valid.',
    'before' => ':attribute harus berupa tanggal sebelum :date.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'unique' => ':attribute sudah digunakan.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berupa file dengan tipe: :values.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'file' => ':attribute maksimal :max KB.',
    ],
    'min' => [
        'string' => ':attribute minimal :min karakter.',
    ],
    'dimensions' => ':attribute memiliki ukuran gambar yang tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'full_name' => 'nama lengkap',
        'phone' => 'nomor telepon',
        'birth_date' => 'tanggal lahir',
        'gender' => 'jenis kelamin',
        'bio' => 'bio',
        'current_password' => 'password saat ini',
        'new_password' => 'password baru',
    ],
];
