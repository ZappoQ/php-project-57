<?php

return [
    'app' => [
        'name' => 'Менеджер задач',
    ],
    'nav' => [
        'tasks' => 'Задачи',
        'task_statuses' => 'Статусы',
        'labels' => 'Метки',
        'profile' => 'Профиль',
        'login' => 'Вход',
        'register' => 'Регистрация',
        'logout' => 'Выход',
    ],
    'common' => [
        'actions' => [
            'edit' => 'Изменить',
            'delete' => 'Удалить',
            'confirm' => 'Вы уверены?',
        ],
        'fields' => [
            'id' => 'ID',
            'name' => 'Имя',
            'description' => 'Описание',
            'created_at' => 'Дата создания',
            'actions' => 'Действия',
        ],
    ],
    'welcome' => [
        'title' => 'Привет от Хекслета!',
        'subtitle' => 'Это простой менеджер задач на Laravel',
        'button' => 'Перейти к задачам',
    ],
    'task' => [
        'fields' => [
            'status' => 'Статус',
            'created_by' => 'Автор',
            'assigned_to' => 'Исполнитель',
            'labels' => 'Метки',
            'label' => 'Метка',
        ],
        'index' => [
            'title' => 'Задачи',
            'buttons' => [
                'create' => 'Создать задачу',
                'apply' => 'Применить',
            ],
        ],
        'create' => [
            'title' => 'Создать задачу',
            'buttons' => [
                'store' => 'Создать',
            ],
        ],
        'edit' => [
            'title' => 'Изменение задачи',
            'buttons' => [
                'update' => 'Обновить',
            ],
        ],
        'show' => [
            'title' => 'Просмотр задачи',
        ],
    ],
    'task_status' => [
        'index' => [
            'title' => 'Статусы',
            'buttons' => [
                'create' => 'Создать статус',
            ],
        ],
        'create' => [
            'title' => 'Создать статус',
            'buttons' => [
                'store' => 'Создать',
            ],
        ],
        'edit' => [
            'title' => 'Изменение статуса',
            'buttons' => [
                'update' => 'Обновить',
            ],
        ],
    ],
    'label' => [
        'index' => [
            'title' => 'Метки',
            'buttons' => [
                'create' => 'Создать метку',
            ],
        ],
        'create' => [
            'title' => 'Создать метку',
            'buttons' => [
                'store' => 'Создать',
            ],
        ],
        'edit' => [
            'title' => 'Изменение метки',
            'buttons' => [
                'update' => 'Обновить',
            ],
        ],
    ],
    'profile' => [
        'delete_hint' => 'Аккаунт можно удалить, только если вы не являетесь автором задач. Задачи, где вы исполнитель, сохранятся без исполнителя.',
        'delete_confirm' => 'После удаления аккаунт нельзя восстановить. Введите пароль, чтобы подтвердить удаление.',
    ],
    'auth' => [
        'fields' => [
            'name' => 'Имя',
            'email' => 'Email',
            'password' => 'Пароль',
            'password_confirmation' => 'Подтверждение',
            'remember' => 'Запомнить меня',
        ],
        'links' => [
            'forgot' => 'Забыли пароль?',
            'registered' => 'Уже зарегистрированы?',
        ],
        'buttons' => [
            'login' => 'Войти',
            'register' => 'Зарегистрировать',
        ],
    ],
];
