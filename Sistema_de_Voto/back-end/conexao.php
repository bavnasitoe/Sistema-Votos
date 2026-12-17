<?php
$servername = "BAVNA-LAPTOP";
$username = "";
$password = "";
$database = "sistemaVoto";


try {

    $conn = new PDO("sqlsrv:Server=$servername;Database=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Connection error" . $e->getMessage();
}


