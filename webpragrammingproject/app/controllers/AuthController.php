<?php

require_once "../app/core/Controller.php";

class AuthController extends Controller {

    public function index() {
        $this->login();
    }


  public function login()
{
    $data = ["error" => ""];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);

        $userModel = $this->model("User");
        $studentModel = $this->model("Student");

        $user = $userModel->findByUsername($username);

        if ($user && password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role"] = $user["role"];
            $_SESSION["username"] = $user["username"];

            // STUDENT LOGIN
            if ($user["role"] === "student") {

                $student = $studentModel->findStudentByUserId($user["id"]);

                if ($student) {
                    $_SESSION["student_id"] = $student["id"];
                    $_SESSION["student_name"] = $student["student_name"];
                }

                header("Location: /webpragrammingproject/public/?url=StudentsController/dashboard");
                exit;
            }

            // ADMIN
            header("Location: /webpragrammingproject/public/?url=AdminController/dashboard");
            exit;
        }

        $data["error"] = "Invalid username or password!";
    }

    $this->view("auth/login", $data);
}




    public function logout() {
        session_destroy();
       header("Location: /webpragrammingproject/public/?url=AuthController/login");

        exit;
    }
}
