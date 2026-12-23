<?php

return [
    'app' => [
        'name' => 'Task Manager',
    ],
    'nav' => [
        'tasks' => 'Tasks',
        'task_statuses' => 'Statuses',
        'labels' => 'Labels',
        'profile' => 'Profile',
        'login' => 'Log in',
        'register' => 'Register',
        'logout' => 'Log out',
    ],
    'common' => [
        'actions' => [
            'edit' => 'Edit',
            'delete' => 'Delete',
            'confirm' => 'Are you sure?',
        ],
        'fields' => [
            'id' => 'ID',
            'name' => 'Name',
            'description' => 'Description',
            'created_at' => 'Created at',
            'actions' => 'Actions',
        ],
    ],
    'welcome' => [
        'title' => 'Hello from Hexlet!',
        'subtitle' => 'A simple task manager built with Laravel',
        'button' => 'Go to tasks',
    ],
    'task' => [
        'fields' => [
            'status' => 'Status',
            'created_by' => 'Author',
            'assigned_to' => 'Assignee',
            'labels' => 'Labels',
            'label' => 'Label',
        ],
        'index' => [
            'title' => 'Tasks',
            'buttons' => [
                'create' => 'Create task',
                'apply' => 'Apply',
            ],
        ],
        'create' => [
            'title' => 'Create task',
            'buttons' => [
                'store' => 'Create',
            ],
        ],
        'edit' => [
            'title' => 'Edit task',
            'buttons' => [
                'update' => 'Update',
            ],
        ],
        'show' => [
            'title' => 'View task',
        ],
    ],
    'task_status' => [
        'index' => [
            'title' => 'Statuses',
            'buttons' => [
                'create' => 'Create status',
            ],
        ],
        'create' => [
            'title' => 'Create status',
            'buttons' => [
                'store' => 'Create',
            ],
        ],
        'edit' => [
            'title' => 'Edit status',
            'buttons' => [
                'update' => 'Update',
            ],
        ],
    ],
    'label' => [
        'index' => [
            'title' => 'Labels',
            'buttons' => [
                'create' => 'Create label',
            ],
        ],
        'create' => [
            'title' => 'Create label',
            'buttons' => [
                'store' => 'Create',
            ],
        ],
        'edit' => [
            'title' => 'Edit label',
            'buttons' => [
                'update' => 'Update',
            ],
        ],
    ],
    'profile' => [
        'delete_hint' => 'You can delete your account only if you have not created any tasks. Tasks assigned to you will be kept without an assignee.',
        'delete_confirm' => 'A deleted account cannot be restored. Enter your password to confirm.',
    ],
    'auth' => [
        'fields' => [
            'name' => 'Name',
            'email' => 'Email',
            'password' => 'Password',
            'password_confirmation' => 'Confirm password',
            'remember' => 'Remember me',
        ],
        'links' => [
            'forgot' => 'Forgot your password?',
            'registered' => 'Already registered?',
        ],
        'buttons' => [
            'login' => 'Log in',
            'register' => 'Register',
        ],
    ],
];
