<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\ValidatesInput;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;

class StudentController extends Controller
{
    use ValidatesInput;

    public function dashboard(): void
    {
        $student = Auth::user();
        $enrollmentModel = new Enrollment();
        $courseModel = new Course();

        $studentId = (int) $student['id'];
        $enrollments = $enrollmentModel->getStudentEnrollments($studentId);
        $enrolledIds = array_column($enrollments, 'course_id');

        $publishedCourses = $courseModel->getPublishedCourses();
        $recommended = array_values(array_filter($publishedCourses, function ($course) use ($enrolledIds) {
            return !in_array($course['id'], $enrolledIds, true);
        }));

        $this->view('student/dashboard', [
            'student' => $student,
            'enrollments' => $enrollments,
            'recommended' => $recommended,
        ]);
    }

    public function showCourse(string $id): void
    {
        $studentId = Auth::id();
        $courseModel = new Course();
        $enrollmentModel = new Enrollment();

        $course = $courseModel->findById((int) $id);
        if (!$course) {
            $this->flash('error', 'Course not found.');
            $this->redirect('/student/dashboard');
        }

        $isEnrolled = $enrollmentModel->isStudentEnrolled($studentId, (int) $id);
        if ($isEnrolled) {
            $enrollmentModel->touchLastAccessed($studentId, (int) $id);
        }

        $this->view('student/course-details', [
            'course' => $course,
            'isEnrolled' => $isEnrolled,
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function enroll(string $courseId): void
    {
        $this->verifyCsrf($_POST['csrf_token'] ?? null);

        $studentId = Auth::id();
        $enrollmentModel = new Enrollment();

        if ($enrollmentModel->isStudentEnrolled($studentId, (int) $courseId)) {
            $this->flash('warning', 'You are already enrolled in this course.');
            $this->redirect('/student/course/' . $courseId);
        }

        if ($enrollmentModel->enrollStudent($studentId, (int) $courseId)) {
            $this->flash('success', 'Enrollment successful!');
            $this->redirect('/student/dashboard');
        }

        $this->flash('error', 'Enrollment failed. Please try again.');
        $this->redirect('/student/course/' . $courseId);
    }

    public function profile(): void
    {
        $student = Auth::user();

        $this->view('student/profile', [
            'student' => $student,
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function updateProfile(): void
    {
        $this->verifyCsrf($_POST['csrf_token'] ?? null);

        $studentId = Auth::id();
        $name = $this->sanitizeString($_POST['name'] ?? '');
        $email = $this->sanitizeString($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || !$this->validateEmail($email)) {
            $this->flash('error', 'Please provide valid profile data.');
            $this->redirect('/student/profile');
        }

        $studentModel = new Student();
        if ($studentModel->emailExistsForOther($email, $studentId)) {
            $this->flash('error', 'Email address already in use.');
            $this->redirect('/student/profile');
        }

        $studentModel->updateProfile($studentId, $name, $email);

        if ($password !== '') {
            if (!$this->validatePassword($password)) {
                $this->flash('error', 'Password does not meet requirements.');
                $this->redirect('/student/profile');
            }
            $studentModel->updatePassword($studentId, $password);
        }

        $this->flash('success', 'Profile updated successfully.');
        $this->redirect('/student/profile');
    }
}
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\ValidatesInput;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;

class StudentController extends Controller
{
    use ValidatesInput;

    public function dashboard(): void
    {
        $student = Auth::user();
        $enrollmentModel = new Enrollment();
        $courseModel = new Course();

        $studentId = (int) $student['id'];
        $enrollments = $enrollmentModel->getStudentEnrollments($studentId);
        $enrolledIds = array_column($enrollments, 'course_id');

        $publishedCourses = $courseModel->getPublishedCourses();
        $recommended = array_values(array_filter($publishedCourses, function ($course) use ($enrolledIds) {
            return !in_array($course['id'], $enrolledIds, true);
        }));

        $this->view('student/dashboard', [
            'student' => $student,
            'enrollments' => $enrollments,
            'recommended' => $recommended,
        ]);
    }

    public function showCourse(string $id): void
    {
        $studentId = Auth::id();
        $courseModel = new Course();
        $enrollmentModel = new Enrollment();

        $course = $courseModel->findById((int) $id);
        if (!$course) {
            $this->flash('error', 'Course not found.');
            $this->redirect('/student/dashboard');
        }

        $isEnrolled = $enrollmentModel->isStudentEnrolled($studentId, (int) $id);
        if ($isEnrolled) {
            $enrollmentModel->touchLastAccessed($studentId, (int) $id);
        }

        $this->view('student/course-details', [
            'course' => $course,
            'isEnrolled' => $isEnrolled,
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function enroll(string $courseId): void
    {
        $this->verifyCsrf($_POST['csrf_token'] ?? null);

        $studentId = Auth::id();
        $enrollmentModel = new Enrollment();

        if ($enrollmentModel->isStudentEnrolled($studentId, (int) $courseId)) {
            $this->flash('warning', 'You are already enrolled in this course.');
            $this->redirect('/student/course/' . $courseId);
        }

        if ($enrollmentModel->enrollStudent($studentId, (int) $courseId)) {
            $this->flash('success', 'Enrollment successful!');
            $this->redirect('/student/dashboard');
        }

        $this->flash('error', 'Enrollment failed. Please try again.');
        $this->redirect('/student/course/' . $courseId);
    }

    public function profile(): void
    {
        $student = Auth::user();

        $this->view('student/profile', [
            'student' => $student,
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function updateProfile(): void
    {
        $this->verifyCsrf($_POST['csrf_token'] ?? null);

        $studentId = Auth::id();
        $name = $this->sanitizeString($_POST['name'] ?? '');
        $email = $this->sanitizeString($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || !$this->validateEmail($email)) {
            $this->flash('error', 'Please provide valid profile data.');
            $this->redirect('/student/profile');
        }

        $studentModel = new Student();
        if ($studentModel->emailExistsForOther($email, $studentId)) {
            $this->flash('error', 'Email address already in use.');
            $this->redirect('/student/profile');
        }

        $studentModel->updateProfile($studentId, $name, $email);

        if ($password !== '') {
            if (!$this->validatePassword($password)) {
                $this->flash('error', 'Password does not meet requirements.');
                $this->redirect('/student/profile');
            }
            $studentModel->updatePassword($studentId, $password);
        }

        $this->flash('success', 'Profile updated successfully.');
        $this->redirect('/student/profile');
    }
}