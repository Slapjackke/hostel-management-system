<?php
require_once "../app/core/Controller.php";

class PaymentsController extends Controller
{
    public function __construct()
    {
       
        // require admin role or session check if needed
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: /webpragrammingproject/public/?url=AuthController/login");
            exit;
        }
    }

    public function index()
    {
        $paymentModel = $this->model("Payment");
        $payments = $paymentModel->getAllPayments();

        $this->view("payments/index", ["payments" => $payments]);
    }
    public function getPaymentsForStudent($student_id)
        {
            $stmt = $this->db->prepare("SELECT * FROM payments WHERE student_id = :id");
            $stmt->bindValue(":id", $student_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }


    public function add()
    {
        $studentModel = $this->model("Student");
        $paymentModel = $this->model("Payment");

        $students = $studentModel->getAllStudents();

        $data = ["error" => "", "success" => "", "students" => $students];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $student_id = $_POST["student_id"];
            $amount = $_POST["amount"];
            $status = $_POST["status"];

            if ($paymentModel->createPayment($student_id, $amount, $status)) {
                $data["success"] = "Payment added successfully!";
            } else {
                $data["error"] = "Failed to add payment.";
            }
        }

        $this->view("payments/add", $data);
    }

    public function delete($id)
    {
        $paymentModel = $this->model("Payment");
        $paymentModel->deletePayment($id);

        header("Location: /webpragrammingproject/public/?url=PaymentsController/index");
        exit;
    }


    public function myPayments()
{
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
        header("Location: /webpragrammingproject/public/?url=AuthController/login");
        exit;
    }

    $paymentModel = $this->model("Payment");
    $student_id = $_SESSION["student_id"];
    
    $payments = $paymentModel->getPaymentsByStudent($student_id);

    $this->view("payments/myPayments", ["payments" => $payments]);
}

}
