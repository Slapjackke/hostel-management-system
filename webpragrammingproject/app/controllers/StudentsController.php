<?php

require_once "../app/core/Controller.php";

class StudentsController extends Controller
{
    public function __construct()
{
    $url = $_GET["url"] ?? "";
    $parts = explode("/", $url);
    $method = $parts[1] ?? "";

    $studentAllowed = ["dashboard", "profile", "myPayments", "myRoom"];

    // redirect if not logged in at all
    if (!isset($_SESSION["role"])) {
        header("Location: /webpragrammingproject/public/?url=AuthController/login");
        exit;
    }

    // RULE FOR STUDENT
    if ($_SESSION["role"] === "student" && !in_array($method, $studentAllowed)) {
        header("Location: /webpragrammingproject/public/?url=StudentsController/dashboard");
        exit;
    }

    // RULE FOR ADMIN
    if ($_SESSION["role"] === "admin" && in_array($method, $studentAllowed)) {
        header("Location: /webpragrammingproject/public/?url=AdminController/dashboard");
        exit;
    }
}


    public function dashboard()
    {
        if (!isset($_SESSION["student_id"]) || $_SESSION["role"] !== "student") {
            header("Location: /webpragrammingproject/public/?url=AuthController/login");
            exit;
        }

        $student = $this->model("Student")->findStudentByUserId($_SESSION["student_id"]);


        $username = $student ? $student["student_name"] : "Student";

        $this->view("students/dashboard", ["username" => $username]);
    }
    public function profile()
{
    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
        header("Location: /webpragrammingproject/public/?url=AuthController/login");
        exit;
    }

    $studentModel = $this->model("Student");

    // student_id in session represents user.id not student.id
    $student = $studentModel->findStudentByUserId($_SESSION['user_id']);

    if (!$student) {
        $student = []; // prevent null errors
    }

    $this->view("students/profile", ["student" => $student]);
}

    public function myPayments()
{
    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
        header("Location: /webpragrammingproject/public/?url=AuthController/login");
        exit;
    }

    $studentModel = $this->model("Student");

// find Student Row from logged in USER
$student = $studentModel->findStudentByUserId($_SESSION['user_id']);

$payments = [];
if ($student) {
    $payments = $this->model("Payment")->getPaymentsByStudentId($student['id']);
}

$this->view("students/my_payments", ["payments" => $payments]);

    $this->view("students/my_payments", [
        "payments" => $payments
    ]);
}



public function myRoom()
{
    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
        header("Location: /webpragrammingproject/public/?url=AuthController/login");
        exit;
    }

    $studentModel = $this->model("Student");

$student = $studentModel->findStudentByUserId($_SESSION['user_id']);

$allocation = [];

if ($student) {
    $allocation = $this->model("Allocation")->getAllocationByStudentId($student['id']);
}

$this->view("students/my_room", ["allocation" => $allocation]);

    $this->view("students/my_room", [
        "allocation" => $allocation
    ]);
}




   
    public function index()
    {
        $studentModel = $this->model("Student");
        $students = $studentModel->getAllStudents();
        $this->view("students/index", ["students" => $students]);
    }

    public function add()
    {
        $data = ["error" => "", "success" => ""];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $student_name = trim($_POST["student_name"]);
            $gender       = trim($_POST["gender"]);
            $email        = trim($_POST["email"]);
            $phone_number = trim($_POST["phone_number"]);

            if (empty($student_name) || empty($gender) || empty($email) || empty($phone_number)) {
                $data["error"] = "All fields are required";
            } else {
                $studentModel = $this->model("Student");
                $userModel    = $this->model("User");

                $student_id = $studentModel->createStudent($student_name, $gender, $email, $phone_number);

                if ($student_id) {

                    $defaultPassword = password_hash($phone_number, PASSWORD_DEFAULT);

                    $username = explode("@", $email)[0]; 

                    $user_id = $userModel->createUser(
                        $student_id,
                        "student",
                        $defaultPassword,
                        $username
                    );

                    $studentModel->updateStudentUserId($student_id, $user_id);

                    $data["success"] = "Student added & login account created!";
                } else {
                    $data["error"] = "Failed to add student";
                }
            }
        }

        $this->view("students/add", $data);
    }

 public function edit($id)
{
    $studentModel = $this->model("Student");
    $student = $studentModel->getStudentById($id);

    if (!$student) {
        die("Student not found!");
    }

    $data = ["student" => $student, "error" => "", "success" => ""];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $student_name = $_POST["student_name"] ?? "";
        $gender = $_POST["gender"] ?? "";
        $email = $_POST["email"] ?? "";
        $phone_number = $_POST["phone_number"] ?? "";

        if (empty($student_name) || empty($gender) || empty($email) || empty($phone_number)) {
            $data["error"] = "All fields are required";
        } else {
            $updated = $studentModel->updateStudent($id, $student_name, $gender, $email, $phone_number);

            if ($updated) {
                $data["success"] = "Student updated successfully!";
                $data["student"] = $studentModel->getStudentById($id); // refresh after update
            } else {
                $data["error"] = "Failed to update student.";
            }
        }
    }

    $this->view("students/edit", $data);
}


    public function delete($id)
    {
        $studentModel = $this->model("Student");
        $userModel    = $this->model("User");

        $userModel->deleteUserByStudentId($id);
        $studentModel->deleteStudent($id);

        header("Location: /webpragrammingproject/public/?url=StudentsController/index");
        exit;
    }
}
