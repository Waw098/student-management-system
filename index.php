<?php
    session_set_cookie_params([
        "httponly"=> true,
        "secure"=> false,
        "samesite"=> "Lax",

    ]);
    session_start();
    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    include("header.php");
    require_once("database.php");
    
    $student_id = $_GET["student_id"]??"";
    $first_name = $_GET["first_name"]??"";
    $last_name = $_GET["last_name"]??"";
    $course = $_GET["course"]??"";
    $conditions = [];
    $params = [];
    if(!empty($student_id)){
        $conditions [] = "student_id LIKE ?";
        $params[] = "%$student_id%";
    }
    if(!empty($first_name)){
        $conditions [] = "first_name LIKE ?";
        $params[] = "%$first_name%";
    }
    if(!empty($last_name)){
        $conditions [] = "last_name LIKE ?";
        $params[] = "%$last_name%";
    }
    if(!empty($course)){
        $conditions [] = "course LIKE ?";
        $params[] = "%$course%";
    }
    $sql = "SELECT * from students";
    if(count($conditions) > 0){
        $sql .= " WHERE ". implode(" AND ", $conditions);
    }
    try{
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    }catch(PDOException $e){
            echo $e->getMessage();
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <div class="search-container">
            <h2>Search Students</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="GET" class="search-form">
                <input type="text" name="student_id" placeholder="Student ID" value="<?= htmlspecialchars($student_id,ENT_QUOTES,"UTF-8") ?>">
                <input type="text" name="first_name" placeholder="First Name" value="<?= htmlspecialchars($first_name,ENT_QUOTES,"UTF-8") ?>">
                <input type="text" name="last_name" placeholder="Last Name" value="<?= htmlspecialchars($last_name,ENT_QUOTES,"UTF-8") ?>">
                <input type="text" name="course" placeholder="Course" value="<?= htmlspecialchars($course,ENT_QUOTES,"UTF-8") ?>">
                <input type="submit" value="Search" name="search">
                <a href="index.php" class="clear-btn">Clear Search</a>

            </form>
        </div>
        <div class="table-section">
            <h2>Student Records</h2>
            <div class="table-container">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Actions</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($students)): ?>
                            <tr>
                                <td colspan="7">No students found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($students as $student){?>
                            <tr>
                                <td><?= htmlspecialchars($student["student_id"],ENT_QUOTES,'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student["first_name"],ENT_QUOTES,'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student["last_name"],ENT_QUOTES,'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student["email"],ENT_QUOTES,'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student["course"],ENT_QUOTES,'UTF-8') ?></td>
                                <td><a href="edit.php?id=<?= htmlspecialchars((string)$student["id"],ENT_QUOTES,'UTF-8') ?>" class="edit-btn">Edit</a></td>
                                <td><form method="post" action="delete.php" onsubmit="return confirm('Are you sure you want to delete this student')" class="delete-form">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars((string)$student["id"],ENT_QUOTES,'UTF-8') ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"],ENT_QUOTES,'UTF-8') ?>">
                                    <input type="submit" name="delete" value="Delete" class="delete-btn"></form></td>
                            </tr>
                                <?php } ?>
                        <?php endif; ?>
                        

                    </tbody>
                    

                </table>
            </div>
        </div>
    </main>
</body>
</html>

