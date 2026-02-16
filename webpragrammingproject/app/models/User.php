<?php
require_once "../app/core/Model.php";

class User extends Model {

    protected $table = "users";

        public function createUser($student_id, $role, $password, $username)
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (student_id, role, password, username)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param("isss", $student_id, $role, $password, $username);
        $stmt->execute();

        return $this->db->insert_id;
    }




public function findByUsername($username)
{
    $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}


}

