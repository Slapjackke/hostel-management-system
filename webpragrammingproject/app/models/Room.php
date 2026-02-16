<?php
require_once "../app/core/Model.php";

class Room extends Model {

    protected $table = "rooms";

    public function getAllRooms() {
        $query = "SELECT * FROM {$this->table}";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function createRoom($room_number, $capacity) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (room_number, capacity, status) VALUES (?, ?, 'available')");
        $stmt->bind_param("si", $room_number, $capacity);
        return $stmt->execute();
    }

    public function findRoom($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

   public function updateRoom($id, $room_number, $capacity, $status) {

    $stmt = $this->db->prepare("UPDATE {$this->table} SET room_number=?, capacity=?, status=? WHERE id=?");

    if (!$stmt) {
        die("SQL ERROR: " . $this->db->error);
    }

  $stmt->bind_param("sisi", $room_number, $capacity, $status, $id);

    if (!$stmt->execute()) {
        die("EXECUTE ERROR: " . $stmt->error);
    }

    return true;
}


    public function deleteRoom($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
