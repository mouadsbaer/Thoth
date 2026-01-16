<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;
use App\Models\Enrollment;

require_once __DIR__ . '/../Models/Course.php';
require_once __DIR__ . '/../Models/Ebrollment.php';

    class StudentController extends Controller{
        public function __construct(){
            if(!isset($_SESSION['student_id'])){
                $this->redirect('/login');
            }
        }

        public function dashboard()
        {
            $coursModel = new Course();

            $enrollmentModel = new Enrollment();

            $studentId = $_SESSION['student_id'];

            $allCourses = $coursModel->getAll();

            $myEnrollments = $enrollmentModel->getStudentEnrollements($studentId);

            $enrolledCourseId = array_column($myEnrollments , 'id');

            foreach($allCourses as &$course){
                $course['is_enrolled'] = in_array($course['id'], $enrolledCourseId);
            }

            $this->view('student/dashboard',[
                'courses' => $allCourses,
                'my_enrollments' => $myEnrollments
            ]);

        }
        public function course($id){
            $coursModel = new Course();
            $enrollmentModel = new Enrollment();

            $studentId = $_SESSION['student_id'];

            $course = $coursModel->getById($id);

            if(!$course){
                $msg = "Cours not found";
                return;
            }

            $isEnrolled = $enrollmentModel->isEnrolled($studentId, $id);

            $this->view('student/course', [
                'course' => $course,
                'is_enrolled' => $isEnrolled
            ]);
        }

        public function enroll($id){
            $enrollmentModel = new Enrollment();
            $studentId = $_SESSION['student_id'];

            if($enrollmentModel->create($studentId, $id)){
                $this->redirect('/student/dashboard');
            }
            else{
                $this->redirect('/student/course/'. $id);
            }
        }
    }


?>