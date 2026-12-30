<?php
    session_set_cookie_params([
        "httponly"=> true,
        "secure"=> false,
        "samesite"=> "Lax",

    ]);
    session_start();
    if (!isset($_SESSION["csrf_token"])){
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    
    }
    require_once("database.php");
    if($_SERVER["REQUEST_METHOD"]!=="POST"){
        exit("Invalid request");
    }
    $token = $_POST["csrf_token"]??"";
    if(!hash_equals($_SESSION["csrf_token"], $token)){
        exit("Invalid CSRF token");
        }
    $id = $_POST["id"];
    if(!filter_var($id, FILTER_VALIDATE_INT, ["options"=>["min_range"=>1]])){
        exit("Invalid ID");
    }
    $sql = "DELETE FROM students where id = ?";
    try{
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        
        if($stmt->rowCount() == 1){
            
            header("Location: index.php");
            exit;
        }else{
            exit("Student not found!");
        }
    }catch(PDOException $e){
        $error = "Something went wrong. Please try again!";
    }
?>