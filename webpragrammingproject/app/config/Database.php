
<?php

class Database {

    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $dbname = "hostelmanagementdb";
    private $conn;

    public function connect() {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $this->host,
                $this->user,
                $this->password,
                $this->dbname
            );

            // good practice
            $this->conn->set_charset("utf8mb4");

            return $this->conn;

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1049) {
                die("Error: The database '{$this->dbname}' does not exist.");
            }

            die("Connection error: " . $e->getMessage());
        }
    }
}


/***

   $servername = "localhost";
   $username ="root";
    $password ="";
    $dbname = "hostelmanagementdb";
    


   // mysqli_report(mysqli_report_S | );
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $connection = new mysqli($servername, $username, $password, $dbname);

    echo "connecion is ok"; 

   
} catch (mysqli_sql_exception $e) {
    if($e->getcode() == 1049){

        echo "error; The database doesn't exist.";
    }else{

        echo "connection error: " .$e->getMessage();
    }

  /***   finally {

        if (isset($connection)){

            $connection->close();
        }
    }
       ***/




?>
