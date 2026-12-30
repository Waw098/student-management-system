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

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $token = $_POST["csrf_token"]??"";
        if(!hash_equals($_SESSION["csrf_token"], $token)){
            exit("Invalid CSRF token");
        }
    }

    $id = $_GET["id"]??$_POST["id"]??null;
    if(!filter_var($id, FILTER_VALIDATE_INT,["options"=>["min_range" =>1]])){
        exit("Invalid ID");

    }
    $sql = "SELECT * from students where id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt ->execute([$id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    if($student === false){
        exit("Student not found!");
    }
    
    $error = "";
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        $first_name = $_POST["first_name"];
        $last_name = $_POST["last_name"];
        $email = $_POST["email"];
        $course = $_POST["course"];
        if(empty($first_name) || empty($last_name) || empty($email) || empty($course)){
            $error= "Please fill in all required fields.";
        }
        else{
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                $error =  "Invalid Email!";
            }
            else{
                $sql = "UPDATE students SET first_name= ?,
                last_name = ?, email = ?, course = ? where id = ?";
                try{
                    $stmt = $pdo->prepare($sql);
                    $stmt ->execute([$first_name, $last_name, $email, $course,$id]);
                    header("Location: index.php");
                    exit;
    
                }catch(PDOException $e){
                    if($e->getCode() === "23000"){
                        $error= "This email address is already registered";
                    }
                    else{
                            $error = "Unable to update student. Please try again.";

                    }
                
            }
        }
    }
    }
    
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php" class="back-btn">Back to Student List</a>
    <div class="form-container">
        <h2>Edit Student</h2>
        <form class="student-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
            <?php if($error!== ""): ?>
                <div class="error-message"><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></div>
            <?php endif; ?>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"],ENT_QUOTES,'UTF-8') ?>">
            <input type="hidden" name="id" value="<?=  htmlspecialchars((string)$student["id"],ENT_QUOTES,'UTF-8') ?>">
            <label>First Name</label><br>
            <input type="text" value="<?= htmlspecialchars($_POST["first_name"]??$student["first_name"]??'',ENT_QUOTES,'UTF-8') ?>" name="first_name"><br>
            <label>Last Name</label><br>
            <input type="text" value="<?= htmlspecialchars($_POST["last_name"]??$student["last_name"]??'',ENT_QUOTES,'UTF-8') ?>" name="last_name"><br>
            <label>Email</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST["email"]??$student["email"]??'',ENT_QUOTES,'UTF-8') ?>"><br>
            <label>Course</label><br>
            <input type="text" name="course" value="<?= htmlspecialchars($_POST["course"]??$student["course"]??'',ENT_QUOTES,'UTF-8') ?>"><br>
            <input class="submit-btn" type="submit" value="Update Student" name="edit">
        </form>
    </div>
</body>
</html>