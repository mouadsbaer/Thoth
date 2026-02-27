<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Course extends Model
{
    public function getPublishedCourses(): array
    {
        $stmt = $this->db->query('
            SELECT * FROM courses WHERE is_published = 1 ORDER BY created_at DESC
        ');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM courses WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $course = $stmt->fetch();
        return $course ?: null;
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM courses WHERE slug = :slug LIMIT 1');
        $stmt->execute([':slug' => $slug]);
        $course = $stmt->fetch();
        return $course ?: null;
    }

    public function getEnrolledStudents(int $courseId): array
    {
        $stmt = $this->db->prepare('
            SELECT s.id, s.name, s.email, e.status, e.progress_percentage
            FROM enrollments e
            JOIN students s ON s.id = e.student_id
            WHERE e.course_id = :course_id
        ');
        $stmt->execute([':course_id' => $courseId]);
        return $stmt->fetchAll();
    }

    public function isStudentEnrolled(int $courseId, int $studentId): bool
    {
        $stmt = $this->db->prepare('
            SELECT 1 FROM enrollments WHERE course_id = :course_id AND student_id = :student_id
        ');
        $stmt->execute([
            ':course_id' => $courseId,
            ':student_id' => $studentId,
        ]);
        return (bool) $stmt->fetchColumn();
    }

    public function getEnrollmentCount(int $courseId): int
    {
        $stmt = $this->db->prepare('
            SELECT COUNT(*) FROM enrollments WHERE course_id = :course_id
        ');
        $stmt->execute([':course_id' => $courseId]);
        return (int) $stmt->fetchColumn();
    }
}