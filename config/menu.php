<?php

return [
    [
        'title' => 'Dashboard',
        'route' => '/dashboard',
        'roles' => ['admin', 'user']
    ],
    [
        'title' => 'Assessment',
        'route' => '/assessment',
        'roles' => ['admin', 'user']
    ],
    [
        'title' => 'Approval',
        'route' => '/approval',
        'roles' => ['admin']
    ],
    [
        'title' => 'Users',
        'route' => '/users',
        'roles' => ['admin']
    ],
];