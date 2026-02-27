<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Enrollment extends Model
{
    public function enrollStudent(int $studentId, int $courseId): bool
    {
        $stmt = $this->db->prepare('
            INSERT INTO enrollments (student_id, course_id)
            VALUES (:student_id, :course_id)
        ');
        try {
            return $stmt->execute([
                ':student_id' => $studentId,
                ':course_id' => $courseId,
            ]);
        } catch (\PDOException $exception) {
            return false;
        }
    }

    public function updateProgress(int $studentId, int $courseId, int $percentage): bool
    {
        $stmt = $this->db->prepare('
            UPDATE enrollments
            SET progress_percentage = :percentage
            WHERE student_id = :student_id AND course_id = :course_id
        ');
        return $stmt->execute([
            ':percentage' => $percentage,
            ':student_id' => $studentId,
            ':course_id' => $courseId,
        ]);
    }

    public function getStudentEnrollments(int $studentId): array
    {
        $stmt = $this->db->prepare('
            SELECT e.*, c.title, c.description, c.thumbnail, c.difficulty_level, c.duration_weeks
            FROM enrollments e
            JOIN courses c ON c.id = e.course_id
            WHERE e.student_id = :student_id
            ORDER BY e.enrollment_date DESC
        ');
        $stmt->execute([':student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public function completeCourse(int $studentId, int $courseId): bool
    {
        $stmt = $this->db->prepare('
            UPDATE enrollments
            SET status = "completed", progress_percentage = 100, completed_at = NOW()
            WHERE student_id = :student_id AND course_id = :course_id
        ');
        return $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId,
        ]);
    }

    public function isStudentEnrolled(int $studentId, int $courseId): bool
    {
        $stmt = $this->db->prepare('
            SELECT 1 FROM enrollments WHERE student_id = :student_id AND course_id = :course_id
        ');
        $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId,
        ]);
        return (bool) $stmt->fetchColumn();
    }

    public function touchLastAccessed(int $studentId, int $courseId): bool
    {
        $stmt = $this->db->prepare('
            UPDATE enrollments SET last_accessed = NOW()
            WHERE student_id = :student_id AND course_id = :course_id
        ');
        return $stmt->execute([
            ':student_id' => $studentId,
            ':course_id' => $courseId,
        ]);
    }
}