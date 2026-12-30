<?php
    $dsn = "mysql:host=localhost;dbname=studentmanagementdb;charset=utf8mb4";
    $db_user = "your_database_username";
    $db_pass = "your_database_password";
    
    try{
       $pdo = new PDO($dsn,$db_user,$db_pass,[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
       ]) ; 
    }
    catch(PDOException $e){
        echo "Unable to connect to the database. Please try again later.". $e->getMessage();
    }
?>