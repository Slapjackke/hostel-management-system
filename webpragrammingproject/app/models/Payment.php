<?php
require_once "../app/core/Model.php";

class Payment extends Model
{
    protected $table = "payments";

    public function getAllPayments() {
        $query = "SELECT p.*, s.student_name 
                  FROM {$this->table} p
                  LEFT JOIN students s ON p.student_id = s.id
                  ORDER BY p.paid_time DESC";

        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
 public function getPaymentsByStudentId($sid)
{
    $stmt = $this->db->prepare("SELECT * FROM payments WHERE student_id = ?");
    $stmt->bind_param("i", $sid);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}





    public function createPayment($student_id, $amount, $status) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (student_id, amount, status, paid_time)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->bind_param("ids", $student_id, $amount, $status);
        return $stmt->execute();
    }

    public function deletePayment($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }


   // public function getPaymentsByStudent($student_id)
    //    {
      //      $sql = "SELECT * FROM payments WHERE student_id = ?";
     //       $stmt = $this->conn->prepare($sql);
    //         $stmt->bind_param("i", $student_id);
   //          $stmt->execute();
    //        $result = $stmt->get_result();
    //    return $result->fetch_all(MYSQLI_ASSOC);
     //   }

}
