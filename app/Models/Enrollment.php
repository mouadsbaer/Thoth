<?php
namespace App\Models;

use App\Core\Model;


class Enrollment extends Model{
    public function create($studentId, $courseId){
        $rqt = "INSERT INTO enrollments(student_id,cours_id) VALUES(:s_id, :c_id)";
        $res = $this->db->prepare($rqt);
        try{
            return $res->execute([
                ':s_id' => $studentId,
                ':c_id' => $courseId
            ]);
        }
        catch(\PDOException $e){
            return false;
        }
    }
    public function getStudentEnrollements($studentId){
        $rqt = "SELECT c.* , e.enrollment_date
        FROM courses c JOIN enrollments e ON c.course_id=e.course_id
        WHERE e.student_id = :s_id ORDER BY e.enrollment_date DESC";
        $res = $this->db->prepare($rqt);
        $res->execute([':s_id'=>$studentId]);
        return $res->fetchAll();
    }

    public function isEnrolled($studentId, $courseId){
        $rqt = "SELECT * FROM enrollments WHERE student_id = :s_id AND course_id = :c_id";
        $res = $this->db->prepare($rqt);
        $res->execute([
            ':s_id' => $studentId,
            'c_id' => $courseId
        ]);
        return (bool) $res->fetch();
    }
}
?>