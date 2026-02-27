<?php

return [
    [
        'method' => 'GET',
        'path' => '/',
        'controller' => 'HomeController',
        'action' => 'index',
    ],
    [
        'method' => 'GET',
        'path' => '/login',
        'controller' => 'AuthController',
        'action' => 'login',
    ],
    [
        'method' => 'POST',
        'path' => '/login',
        'controller' => 'AuthController',
        'action' => 'loginPost',
    ],
    [
        'method' => 'GET',
        'path' => '/register',
        'controller' => 'AuthController',
        'action' => 'register',
    ],
    [
        'method' => 'POST',
        'path' => '/register',
        'controller' => 'AuthController',
        'action' => 'registerPost',
    ],
    [
        'method' => 'GET',
        'path' => '/logout',
        'controller' => 'AuthController',
        'action' => 'logout',
        'protected' => true,
    ],
    [
        'method' => 'GET',
        'path' => '/student/dashboard',
        'controller' => 'StudentController',
        'action' => 'dashboard',
        'protected' => true,
    ],
    [
        'method' => 'GET',
        'path' => '/student/course/{id}',
        'controller' => 'StudentController',
        'action' => 'showCourse',
        'protected' => true,
    ],
    [
        'method' => 'POST',
        'path' => '/student/enroll/{courseId}',
        'controller' => 'StudentController',
        'action' => 'enroll',
        'protected' => true,
    ],
    [
        'method' => 'GET',
        'path' => '/student/profile',
        'controller' => 'StudentController',
        'action' => 'profile',
        'protected' => true,
    ],
    [
        'method' => 'POST',
        'path' => '/student/profile',
        'controller' => 'StudentController',
        'action' => 'updateProfile',
        'protected' => true,
    ],
];
