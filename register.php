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

    include("header.php");
    require_once("database.php");
    
        
?>
<?php
    $error = "";
    if($_SERVER["REQUEST_METHOD"] == "POST")  {
        $token = $_POST["csrf_token"]??"";
        if(!hash_equals($_SESSION["csrf_token"], $token)){
            exit("Invalid CSRF token.");
        }
        $student_id = $_POST["student_id"];
        $first_name = $_POST["first_name"];
        $last_name = $_POST["last_name"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $gender = $_POST["gender"];
        $date_of_birth = $_POST["date_of_birth"];
        $course = $_POST["course"];

        
        
        if(empty($student_id) || empty($first_name) || empty($last_name) || empty($email) ||empty($course)) {
            $error= "Please fill in all required fields.";
        }
        else{
            if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
                $error =  "Invalid Email";
            }
            else{
                $sql = "INSERT INTO students (student_id,first_name,last_name,email,phone,gender,date_of_birth,course)
                values (?,?,?,?,?,?,?,?)";
                
                try{
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$student_id,$first_name,$last_name,$email,$phone,$gender,$date_of_birth,$course]);
                    header("Location: index.php");
                    exit;
                }catch(PDOException $e) {
                    if(isset( $e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                        $error= "Student ID or Email already exists.";
                    }
                    else{
                        $error= "Something went wrong. Try again!";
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
    
    <div class="form-container">
        <h2>Add New Student</h2>
        <form class="student-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
            <?php if(!empty($error)): ?>
                <div class="error-message"><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></div>
            <?php endif;?>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"],ENT_QUOTES,'UTF-8') ?>">
            <label>Student ID:</label>
            <input type="text" name="student_id" value="<?= htmlspecialchars($student_id??'',ENT_QUOTES,'UTF-8') ?>"><br>
            <label>First Name:</label>
            <input type="text" name="first_name"value="<?= htmlspecialchars($first_name??'',ENT_QUOTES,'UTF-8') ?>"><br>
            <label>Last Name:</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($last_name??'',ENT_QUOTES,'UTF-8') ?>"><br>
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email??'',ENT_QUOTES,'UTF-8') ?>"><br>
            <label>Phone number</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($phone??'',ENT_QUOTES,'UTF-8') ?>"><br>
            <label>Gender</label>
            <select name="gender">
                <option>Male</option>
                <option>Female</option>
                <option>Others</option>
            </select><br>
            <label>Date of Birth:</label>
            <input type="date" name="date_of_birth" value="<?= htmlspecialchars($date_of_birth??'',ENT_QUOTES,'UTF-8') ?>"><br>
            <label>Course</label>
            <input type="text" name="course" value="<?= htmlspecialchars($course??'',ENT_QUOTES,'UTF-8') ?>"><br>
            
            <input class="submit-btn" type="submit" name="add" value="Add Student">



        </form>
    </div>
</body>
</html>
