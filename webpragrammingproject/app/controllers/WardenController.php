<?php

require_once "../app/core/Controller.php";

class WardenController extends Controller {

    public function dashboard() {

        if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "warden") {
            header("Location: /webpragrammingproject/public/?url=AuthController/login");
            exit;
        }

        $data = [
            "username" => $_SESSION["username"]
        ];

        $this->view("warden/dashboard", $data);
    }
}
