<?php

namespace App\Models;

use App\Core\Model;

class Student extends Model{

    public function register($name, $email, $password){
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);

        $rqt = 'INSERT INTO students(name, email, pass) VALUES (:name , :email, :pass)';
        $res = $this->db->prepare($rqt);
        return $res->execute([
            ':name' => $name,
            ':email' => $email,
            ':pass' => $password
        ]);
    }

    public function login($email, $pass){
        $rqt = "SELECT * FROM students WHERE email = :email";
        $res = $this->db->prepare($rqt);
        $res->execute([':email'=>$email]);
        $student = $res->fetch();
        if($student && password_verify($pass, $student['pass'])){
            return $student;
        }
        return false;
    }

    public function findByEmail($email){
        $rqt = "SELECT * FROM courses WHERE email = :email";
        $res = $this->db->prepare($rqt);
        $res->execute([':email'=>$email]);
        return $data = $res->fetch();
    }

}



?>