<?php

require_once "../app/core/Controller.php";

class AdminController extends Controller {

    public function dashboard() {

        if (!isset($_SESSION["user_id"])) {
            header("Location: /webpragrammingproject/public/?url=AuthController/login");
            exit;
        }

        // Load the admin dashboard view
        $this->view("admin/dashboard", [
            "username" => $_SESSION["username"]
        ]);
    }

}
