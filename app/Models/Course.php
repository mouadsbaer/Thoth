<?php

namespace App\Models;

use App\Core\Model;

class Course extends Model{
    public function getAll(){
        $rqt = "SELECT * FROM courses ORDER BY created_at DESC";
        $res = $this->db->query($rqt);
        return $res->fetchAll();
    }
    public function getById($id){
        $rqt = "SELECT * FROM courses WHERE cours_id = :id";
        $res = $this->db->preapare($rqt);
        $res->execute([':id'=> $id]);
        return $res->fetch();
    }
}



?>