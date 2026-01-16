<?php

namespace App\Controllers;

use App\Models\Student;
use App\Core\Controller;

require_once __DIR__ . '/../Models/Student.php';

class AuthController extends Controller{
    public function login()
    {
        if(isset($_SESSION['student_id'])){
            $this->redirect('/student/dashboard');
        }
        $this->view('student/login');
    }

    public function loginPost()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL)
        }
    }
}


?>