<?php
$host = "localhost";
$dbname = "clothing_store";
$username = "root";
$password = "";

try{

 $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

 $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//  echo "Successfully Connected to the Database!";
}catch ( PDOException $e){

die("Connection Failed: " .$e->getMessage());
}

