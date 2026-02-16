<?php
require_once "../app/core/Model.php";

class Allocation extends Model {

    protected $table = "allocation";

 public function getAllocationByStudentId($sid)
{
    $stmt = $this->db->prepare("
        SELECT a.*, r.room_number 
        FROM allocation a
        LEFT JOIN rooms r ON r.id = a.room_id
        WHERE a.student_id = ?
        LIMIT 1
    ");
    $stmt->bind_param("i", $sid);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}






    public function getAll() {
        $query = "SELECT a.*, s.student_name, r.room_number 
                  FROM {$this->table} a
                  LEFT JOIN students s ON a.student_id = s.id
                  LEFT JOIN rooms r ON a.room_id = r.id
                  ORDER BY a.allocation_time DESC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findByStudent($student_id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE student_id = ? LIMIT 1");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function countByRoom($room_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as cnt FROM {$this->table} WHERE room_id = ?");
        $stmt->bind_param("i", $room_id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return (int)$res['cnt'];
    }

    public function create($student_id, $room_id) {
        // check if student already has allocation
        $existing = $this->findByStudent($student_id);
        if ($existing) {
            return ["ok" => false, "msg" => "Student already allocated to a room."];
        }

        // check room capacity
        // get capacity and status
        $stmt = $this->db->prepare("SELECT capacity FROM rooms WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $room_id);
        $stmt->execute();
        $room = $stmt->get_result()->fetch_assoc();
        if (!$room) {
            return ["ok" => false, "msg" => "Selected room not found."];
        }

        $capacity = (int)$room['capacity'];
        $occupied = $this->countByRoom($room_id);

        if ($occupied >= $capacity) {
            // optionally update room status to 'occupied'
            $stmt2 = $this->db->prepare("UPDATE rooms SET status = 'occupied' WHERE id = ?");
            $stmt2->bind_param("i", $room_id);
            $stmt2->execute();

            return ["ok" => false, "msg" => "Room is occupied."];
        }

        // create allocation
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (student_id, room_id, allocation_time) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $student_id, $room_id);
        if (!$stmt->execute()) {
            return ["ok" => false, "msg" => "DB error: " . $stmt->error];
        }

        // if room is now occupied after adding, update status
        $occupiedAfter = $this->countByRoom($room_id);
        if ($occupiedAfter >= $capacity) {
            $stmt3 = $this->db->prepare("UPDATE rooms SET status = 'occupied' WHERE id = ?");
            $stmt3->bind_param("i", $room_id);
            $stmt3->execute();
        } else {
            // ensure room is available
            $stmt4 = $this->db->prepare("UPDATE rooms SET status = 'available' WHERE id = ?");
            $stmt4->bind_param("i", $room_id);
            $stmt4->execute();
        }

        return ["ok" => true, "msg" => "Allocated successoccupiedy."];
    }

    public function deleteAllocation($id) {
        // before delete, get room id to possibly update status after deletion
        $stmt = $this->db->prepare("SELECT room_id FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $room_id = $row ? (int)$row['room_id'] : null;

        $stmtDel = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmtDel->bind_param("i", $id);
        $ok = $stmtDel->execute();

        if ($ok && $room_id) {
            // if room was occupied, make it available if now below capacity
            $stmt2 = $this->db->prepare("SELECT capacity FROM rooms WHERE id = ?");
            $stmt2->bind_param("i", $room_id);
            $stmt2->execute();
            $room = $stmt2->get_result()->fetch_assoc();
            $capacity = (int)$room['capacity'];
            $occupied = $this->countByRoom($room_id);

            $newStatus = ($occupied >= $capacity) ? 'occupied' : 'available';
            $stmt3 = $this->db->prepare("UPDATE rooms SET status = ? WHERE id = ?");
            $stmt3->bind_param("si", $newStatus, $room_id);
            $stmt3->execute();
        }

        return $ok;
    }
}
