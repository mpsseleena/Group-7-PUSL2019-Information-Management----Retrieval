
<?php

$server = 'localhost\SQLEXPRESS';
$database = 'AIFreelanceServicesdb';

try {

    $conn = new PDO(
        "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=true"
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Database connection failed: " . $e->getMessage());

}

?>
