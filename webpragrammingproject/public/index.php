<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../app/core/App.php";
require_once "../app/core/Controller.php";
require_once "../app/core/Model.php";

$app = new App();
