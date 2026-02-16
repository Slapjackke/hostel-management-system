<?php
require_once "../app/core/Controller.php";

class RoomsController extends Controller
{
    public function __construct() {
       

    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
        echo "<h3>REDIRECTING BECAUSE ROLE NOT FOUND</h3>";
        exit;
        header("Location: /webpragrammingproject/public/?url=AuthController/login");
        exit;
    }


    }

    public function index()
    {
        $roomModel = $this->model("Room");
        $rooms = $roomModel->getAllRooms();

        $this->view("rooms/index", ["rooms" => $rooms]);
    }

    public function add()
    {
        $data = ["error" => "", "success" => ""];
        
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            
  
    $room_number = trim($_POST["room_number"]);
    $capacity = trim($_POST["capacity"]);
    
            $room_number = trim($_POST["room_number"]);
            $capacity = trim($_POST["capacity"]);

            if (empty($room_number) || empty($capacity)) {
                $data["error"] = "All fields are required.";
            } else {
                $roomModel = $this->model("Room");
                if ($roomModel->createRoom($room_number, $capacity)) {
                    $data["success"] = "Room added successfully!";
                } else {
                    $data["error"] = "Failed to add room.";
                }
            }
        }

        $this->view("rooms/add", $data);
    }

   public function edit($id)
{
    $roomModel = $this->model("Room");
    $room = $roomModel->findRoom($id);

    if (!$room) {
        die("Room not found!");
    }

    $data = ["room" => $room, "error" => "", "success" => ""];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $room_number = trim($_POST["room_number"]);
        $capacity = trim($_POST["capacity"]);
        $status = trim($_POST["status"]);

        if ($roomModel->updateRoom($id, $room_number, $capacity, $status)) {
            $data["success"] = "Room updated successfully!";
            $data["room"] = $roomModel->findRoom($id); // Refresh updated values
        } else {
            $data["error"] = "Failed to update room.";
        }
    }

    $this->view("rooms/edit", $data);
}




    public function delete($id)
    {
        $roomModel = $this->model("Room");
        $roomModel->deleteRoom($id);

        header("Location: /webpragrammingproject/public/?url=RoomsController/index");
        exit;
    }
}
