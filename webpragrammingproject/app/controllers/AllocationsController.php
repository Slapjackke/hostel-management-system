<?php
require_once "../app/core/Controller.php";

class AllocationsController extends Controller
{
    public function __construct()
    {
        // Only admin can manage allocations
        if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
            header("Location: /webpragrammingproject/public/?url=AuthController/login");
            exit;
        }
    }

    public function index()
    {
        $allocationModel = $this->model("Allocation");
        $allocations = $allocationModel->getAll();

        $this->view("allocations/index", ["allocations" => $allocations]);
    }


    public function myRoom()
{
    if (!isset($_SESSION["student_id"]) || $_SESSION["role"] !== "student") {
        header("Location: /webpragrammingproject/public/?url=AuthController/login");
        exit;
    }

    $allocationModel = $this->model("Allocation");
    $room = $allocationModel->getRoomByStudent($_SESSION["student_id"]);

    $this->view("students/my_room", ["room" => $room]);
}

    public function add()
    {
        $studentModel = $this->model("Student");
        $roomModel = $this->model("Room");
        $allocationModel = $this->model("Allocation");

        $students = $studentModel->getAllStudents();
        $rooms = $roomModel->getAllRooms();

        $data = ["error" => "", "success" => "", "students" => $students, "rooms" => $rooms];

       if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = $_POST["student_id"];
    $room_id = $_POST["room_id"];

    $result = $allocationModel->create($student_id, $room_id);

    if ($result["ok"]) {
        $data["success"] = $result["msg"];
    } else {
        $data["error"] = $result["msg"];
    }
}


        $this->view("allocations/add", $data);
    }

    public function delete($id)
    {
        $allocationModel = $this->model("Allocation");
        $allocationModel->deleteAllocation($id);

        header("Location: /webpragrammingproject/public/?url=AllocationsController/index");
        exit;
    }
}
