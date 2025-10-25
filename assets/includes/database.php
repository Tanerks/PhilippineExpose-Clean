<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "philexposedb";

$dsn = "mysql:host=$host;dbname=$dbname;";
try {
    $con = new PDO($dsn, $username, $password);
    // echo "connected succesfully";
} catch (\Throwable $th) {
    // die("Connection failed: " . $e->getMessage());
}
