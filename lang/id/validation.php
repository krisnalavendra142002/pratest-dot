<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'The :attribute must be accepted.',
    'accepted_if' => 'The :attribute must be accepted when :other is :value.',
    'active_url' => 'The :attribute is not a valid URL.',
    'after' => 'The :attribute must be a date after :date.',
    'after_or_equal' => 'The :attribute must be a date after or equal to :date.',
    'alpha' => ':attribute hanya boleh diisi dengan huruf',
    'alpha_dash' => ':attribute hanya boleh diisi dengan huruf, angka, strip dan underscore',
    'alpha_num' => ':attribute hanya boleh diisi dengan huruf dan angka',
    'array' => 'The :attribute must be an array.',
    'before' => 'The :attribute must be a date before :date.',
    'before_or_equal' => 'The :attribute must be a date before or equal to :date.',
    'between' => [
        'array' => ':attribute harus berisi antara :min sampai :max item',
        'file' => ':attribute harus berukuran antara :min sampai :max Kb',
        'numeric' => ':attribute harus bernilai antara :min sampai :max',
        'string' => ':attribute harus berisi antara :min sampai :max karakter',
    ],
    'boolean' => 'The :attribute field must be true or false.',
    'confirmed' => ':attribute tidak sama',
    'current_password' => 'Kata sandi yang Anda masukan salah',
    'date' => ':attribute bukan tanggal yang valid',
    'date_equals' => 'The :attribute must be a date equal to :date.',
    'date_format' => 'The :attribute does not match the format :format.',
    'declined' => 'The :attribute must be declined.',
    'declined_if' => 'The :attribute must be declined when :other is :value.',
    'different' => 'The :attribute and :other must be different.',
    'digits' => ':attribute harus diisi dengan :digits angka',
    'digits_between' => ':attribute harus diisi antara :min sampai :max angka',
    'dimensions' => 'The :attribute has invalid image dimensions.',
    'distinct' => 'The :attribute field has a duplicate value.',
    'email' => ':attribute yang Anda masukan tidak valid',
    'ends_with' => 'The :attribute must end with one of the following: :values.',
    'enum' => ':attribute yang Anda pilih tidak valid',
    'exists' => ':attribute yang Anda pilih tidak valid',
    'file' => 'The :attribute must be a file.',
    'filled' => 'The :attribute field must have a value.',
    'gt' => [
        'array' => 'The :attribute must have more than :value items.',
        'file' => 'The :attribute must be greater than :value kilobytes.',
        'numeric' => 'The :attribute must be greater than :value.',
        'string' => 'The :attribute must be greater than :value characters.',
    ],
    'gte' => [
        'array' => 'The :attribute must have :value items or more.',
        'file' => 'The :attribute must be greater than or equal to :value kilobytes.',
        'numeric' => 'The :attribute must be greater than or equal to :value.',
        'string' => 'The :attribute must be greater than or equal to :value characters.',
    ],
    'image' => ':attribute harus berupa gambar',
    'in' => ':attribute yang Anda pilih tidak valid',
    'in_array' => 'The :attribute field does not exist in :other.',
    'integer' => ':attribute hanya boleh diisi dengan angka',
    'ip' => ':attribute yang Anda masukan tidak valid',
    'ipv4' => 'The :attribute must be a valid IPv4 address.',
    'ipv6' => 'The :attribute must be a valid IPv6 address.',
    'json' => 'The :attribute must be a valid JSON string.',
    'lt' => [
        'array' => 'The :attribute must have less than :value items.',
        'file' => 'The :attribute must be less than :value kilobytes.',
        'numeric' => 'The :attribute must be less than :value.',
        'string' => 'The :attribute must be less than :value characters.',
    ],
    'lte' => [
        'numeric' => ':attribute tidak boleh lebih dari :value',
        'file' => 'The :attribute must be less than or equal to :value kilobytes.',
        'numeric' => 'The :attribute must be less than or equal to :value.',
        'string' => 'The :attribute must be less than or equal to :value characters.',
    ],
    'mac_address' => 'The :attribute must be a valid MAC address.',
    'max' => [
        'array' => ':attribute tidak boleh lebih dari :max item',
        'file' => ':attribute tidak boleh lebih dari :max Kb',
        'numeric' => ':attribute tidak boleh lebih dari :max',
        'string' => ':attribute maksimal diisi dengan :max karakter',
    ],
    'mimes' => ':attribute harus menggunakan file :values',
    'mimetypes' => 'The :attribute must be a file of type: :values.',
    'min' => [
        'array' => ':attribute tidak boleh kurang dari :min item',
        'file' => ':attribute tidak boleh kurang dari :min Kb',
        'numeric' => ':attribute tidak boleh kurang dari :min',
        'string' => ':attribute tidak boleh kurang dari :min karakter',
    ],
    'multiple_of' => 'The :attribute must be a multiple of :value.',
    'not_in' => ':attribute yang Anda pilih tidak valid',
    'not_regex' => 'The :attribute format is invalid.',
    'numeric' => ':attribute hanya boleh diisi dengan angka bulat atau desimal',
    'password' => 'The password is incorrect.',
    'present' => 'The :attribute field must be present.',
    'prohibited' => 'The :attribute field is prohibited.',
    'prohibited_if' => 'The :attribute field is prohibited when :other is :value.',
    'prohibited_unless' => 'The :attribute field is prohibited unless :other is in :values.',
    'prohibits' => 'The :attribute field prohibits :other from being present.',
    'regex' => 'The :attribute format is invalid.',
    'required' => ':attribute harus diisi',
    'required_array_keys' => 'The :attribute field must contain entries for: :values.',
    'required_if' => ':attribute harus diisi apabila :other bernilai :value',
    'required_unless' => ':attribute harus diisi kecuali :other bernilai :values',
    'required_with' => ':attribute harus diisi apabila ada :values',
    'required_with_all' => 'The :attribute field is required when :values are present.',
    'required_without' => 'The :attribute field is required when :values is not present.',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same' => ':attribute harus sama dengan :other',
    'size' => [
        'array' => 'The :attribute must contain :size items.',
        'file' => 'The :attribute must be :size kilobytes.',
        'numeric' => 'The :attribute must be :size.',
        'string' => 'The :attribute must be :size characters.',
    ],
    'starts_with' => 'The :attribute must start with one of the following: :values.',
    'string' => ':attribute harus berupa teks',
    'timezone' => 'The :attribute must be a valid timezone.',
    'unique' => ':attribute sudah ada',
    'uploaded' => 'The :attribute failed to upload.',
    'url' => 'The :attribute must be a valid URL.',
    'uuid' => 'The :attribute must be a valid UUID.',
    'number' => ':attribute hanya boleh diisi dengan angka',
    'decimal' => ':attribute hanya boleh diisi dengan angka dan titik',
    'selected' => 'Anda belum memilih :attribute',
    'amount' => 'Nominal angsurannya sudah melebihi batas gaji',
    'old_password' => 'Password lama yang anda masukkan salah',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
