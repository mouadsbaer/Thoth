<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\ValidatesInput;
use App\Models\Student;

class AuthController extends Controller
{
    use ValidatesInput;

    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('/student/dashboard');
        }

        $this->view('login', [
            'csrf' => $this->csrfToken(),
        ], 'layouts/guest');
    }

    public function loginPost(): void
    {
        $this->verifyCsrf($_POST['csrf_token'] ?? null);

        $email = $this->sanitizeString($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        Session::flash('old', ['email' => $email]);

        if (!$this->validateEmail($email) || $password === '') {
            $this->flash('error', 'Please provide a valid email and password.');
            $this->redirect('/login');
        }

        if (!Auth::attempt($email, $password, $remember)) {
            $this->flash('error', 'Invalid credentials or too many attempts.');
            $this->redirect('/login');
        }

        $target = $_SESSION['intended_url'] ?? '/student/dashboard';
        unset($_SESSION['intended_url']);
        $this->redirect($target);
    }

    public function register(): void
    {
        if (Auth::check()) {
            $this->redirect('/student/dashboard');
        }

        $this->view('register', [
            'csrf' => $this->csrfToken(),
        ], 'layouts/guest');
    }

    public function registerPost(): void
    {
        $this->verifyCsrf($_POST['csrf_token'] ?? null);

        $name = $this->sanitizeString($_POST['name'] ?? '');
        $email = $this->sanitizeString($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $terms = isset($_POST['terms']);

        Session::flash('old', ['name' => $name, 'email' => $email]);

        if ($name === '' || !$this->validateEmail($email) || !$this->validatePassword($password) || !$terms) {
            $this->flash('error', 'Please complete the form with valid details.');
            $this->redirect('/register');
        }

        $studentModel = new Student();
        if ($studentModel->findByEmail($email)) {
            $this->flash('error', 'Email address already registered.');
            $this->redirect('/register');
        }

        $studentModel->create($name, $email, $password);
        $this->flash('success', 'Account created successfully. You can now log in.');
        $this->redirect('/login');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }
}
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\ValidatesInput;
use App\Models\Student;

class AuthController extends Controller
{
    use ValidatesInput;

    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('/student/dashboard');
        }

        $this->view('login', [
            'csrf' => $this->csrfToken(),
        ], 'layouts/guest');
    }

    public function loginPost(): void
    {
        $this->verifyCsrf($_POST['csrf_token'] ?? null);

        $email = $this->sanitizeString($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        Session::flash('old', ['email' => $email]);

        if (!$this->validateEmail($email) || $password === '') {
            $this->flash('error', 'Please provide a valid email and password.');
            $this->redirect('/login');
        }

        if (!Auth::attempt($email, $password, $remember)) {
            $this->flash('error', 'Invalid credentials or too many attempts.');
            $this->redirect('/login');
        }

        $target = $_SESSION['intended_url'] ?? '/student/dashboard';
        unset($_SESSION['intended_url']);
        $this->redirect($target);
    }

    public function register(): void
    {
        if (Auth::check()) {
            $this->redirect('/student/dashboard');
        }

        $this->view('register', [
            'csrf' => $this->csrfToken(),
        ], 'layouts/guest');
    }

    public function registerPost(): void
    {
        $this->verifyCsrf($_POST['csrf_token'] ?? null);

        $name = $this->sanitizeString($_POST['name'] ?? '');
        $email = $this->sanitizeString($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $terms = isset($_POST['terms']);

        Session::flash('old', ['name' => $name, 'email' => $email]);

        if ($name === '' || !$this->validateEmail($email) || !$this->validatePassword($password) || !$terms) {
            $this->flash('error', 'Please complete the form with valid details.');
            $this->redirect('/register');
        }

        $studentModel = new Student();
        if ($studentModel->findByEmail($email)) {
            $this->flash('error', 'Email address already registered.');
            $this->redirect('/register');
        }

        $studentModel->create($name, $email, $password);
        $this->flash('success', 'Account created successfully. You can now log in.');
        $this->redirect('/login');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }
}