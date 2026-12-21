<?php

return [
    'required' => 'Это обязательное поле',
    'unique' => ':attribute уже существует',
    'email' => 'Введите корректный email',
    'confirmed' => 'Пароль и подтверждение не совпадают',
    'min' => [
        'string' => ':attribute должен иметь длину не менее :min символов',
    ],
    'max' => [
        'string' => ':attribute не может быть длиннее :max символов',
    ],
    'attributes' => [
        'name' => 'Поле имени',
        'email' => 'Email',
        'password' => 'Пароль',
        'description' => 'Описание',
        'status_id' => 'Статус',
        'assigned_to_id' => 'Исполнитель',
    ],
];
