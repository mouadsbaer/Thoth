<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Student extends Model
{
    public function create(string $name, string $email, string $password): bool
    {
        $hashPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $this->db->prepare('
            INSERT INTO students (name, email, password)
            VALUES (:name, :email, :password)
        ');

        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hashPassword,
        ]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch();
        return $student ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $student = $stmt->fetch();
        return $student ?: null;
    }

    public function authenticate(string $email, string $password): ?array
    {
        $student = $this->findByEmail($email);
        if ($student && password_verify($password, $student['password'])) {
            return $student;
        }
        return null;
    }

    public function getCourses(int $studentId): array
    {
        $stmt = $this->db->prepare('
            SELECT c.*, e.progress_percentage, e.status, e.last_accessed
            FROM enrollments e
            JOIN courses c ON c.id = e.course_id
            WHERE e.student_id = :student_id
            ORDER BY e.enrollment_date DESC
        ');
        $stmt->execute([':student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    public function hasCourse(int $studentId, int $courseId): bool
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

    public function updateLastLogin(int $studentId): bool
    {
        $stmt = $this->db->prepare('
            UPDATE students SET last_login = NOW() WHERE id = :id
        ');
        return $stmt->execute([':id' => $studentId]);
    }

    public function generateRememberToken(int $studentId): string
    {
        $token = bin2hex(random_bytes(32));
        $hashed = hash('sha256', $token);
        $expiry = date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30);

        $stmt = $this->db->prepare('
            UPDATE students
            SET remember_token = :token, remember_token_expiry = :expiry
            WHERE id = :id
        ');
        $stmt->execute([
            ':token' => $hashed,
            ':expiry' => $expiry,
            ':id' => $studentId,
        ]);

        return $token;
    }

    public function validateRememberToken(string $token): ?array
    {
        $hashed = hash('sha256', $token);
        $stmt = $this->db->prepare('
            SELECT * FROM students
            WHERE remember_token = :token AND remember_token_expiry > NOW()
            LIMIT 1
        ');
        $stmt->execute([':token' => $hashed]);
        $student = $stmt->fetch();
        return $student ?: null;
    }

    public function clearRememberToken(int $studentId): void
    {
        $stmt = $this->db->prepare('
            UPDATE students SET remember_token = NULL, remember_token_expiry = NULL
            WHERE id = :id
        ');
        $stmt->execute([':id' => $studentId]);
    }

    public function updateProfile(int $studentId, string $name, string $email): bool
    {
        $stmt = $this->db->prepare('
            UPDATE students SET name = :name, email = :email WHERE id = :id
        ');
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':id' => $studentId,
        ]);
    }

    public function updatePassword(int $studentId, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare('
            UPDATE students SET password = :password WHERE id = :id
        ');
        return $stmt->execute([
            ':password' => $hash,
            ':id' => $studentId,
        ]);
    }

    public function emailExistsForOther(string $email, int $studentId): bool
    {
        $stmt = $this->db->prepare('
            SELECT 1 FROM students WHERE email = :email AND id != :id
        ');
        $stmt->execute([
            ':email' => $email,
            ':id' => $studentId,
        ]);
        return (bool) $stmt->fetchColumn();
    }
}