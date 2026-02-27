<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;

class HomeController extends Controller
{
    protected string $layout = 'layouts/guest';

    public function index(): void
    {
        $courses = (new Course())->getPublishedCourses();

        $this->view('home', [
            'courses' => $courses,
        ]);
    }
}
