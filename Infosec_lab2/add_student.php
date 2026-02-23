<?php
session_start();
include("db.php");

// Access control
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// Session timeout 30 min
if(isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)){
    session_destroy();
    header("Location: login.php");
    exit();
}
$_SESSION['last_activity'] = time();

if(isset($_POST['add'])){

    $student_id = trim($_POST['student_id']);
    $fullname = trim($_POST['fullname']);
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $course = trim($_POST['course']);
    $course_description = trim($_POST['course_description']);

    if(!ctype_digit($student_id)){
        $error = "Student ID must contain numbers only.";
    }
    elseif(!$email){
        $error = "Invalid email format.";
    }
    else {

        $check = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
        $check->bind_param("s", $student_id);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $error = "Student ID already exists.";
        } else {

            $stmt = $conn->prepare("INSERT INTO students (student_id, fullname, email, course, course_description) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $student_id, $fullname, $email, $course, $course_description);
            $stmt->execute();
            $stmt->close();

            header("Location: dashboard.php");
            exit();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Student</h2>
<?php if(isset($error)) echo '<p style="color:red;">'.$error.'</p>'; ?>
<form method="POST">
   Student ID: 
<input type="text" name="student_id" pattern="[0-9]+" title="Numbers only" required><br>
    Full Name: <input type="text" name="fullname" required><br>
    Email: <input type="email" name="email" required><br>
    Course: <input type="text" name="course" required><br>
    Course Description: <input type="text" name="course_description"><br>
    <button name="add">Add</button>
</form>
</body>
</html>