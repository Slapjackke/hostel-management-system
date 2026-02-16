<?php
require_once "../app/core/Model.php";

class Student extends Model
{
    protected $table = "students";

    public function getAllStudents() {
        $query = "SELECT * FROM {$this->table}";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function createStudent($student_name, $gender, $email, $phone_number)
{
    $stmt = $this->db->prepare("
        INSERT INTO students (student_name, gender, email, phone_number)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("ssss", $student_name, $gender, $email, $phone_number);
    $stmt->execute();

    // Get inserted student ID
    return $this->db->insert_id;
}

public function updateStudentUserId($student_id, $user_id)
{
    $stmt = $this->db->prepare("UPDATE students SET user_id = ? WHERE id = ?");
    $stmt->bind_param("ii", $user_id, $student_id);
    return $stmt->execute();
}

public function getStudentById($id)
{
    $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}



  public function findStudentByUserId($user_id)
{
    $stmt = $this->db->prepare("SELECT * FROM students WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}






    public function updateStudent($id, $student_name, $gender, $email, $phone_number) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET student_name = ?, gender = ?, email = ?, phone_number = ?
            WHERE id = ?
        ");
        $stmt->bind_param("ssssi", $student_name, $gender, $email, $phone_number, $id);
        return $stmt->execute();
    }

    public function deleteStudent($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
