<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Prepared statement
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if(password_verify($password, $hashed_password)){
            session_regenerate_id(true); // prevent session fixation
            $_SESSION['user'] = $username;
            $_SESSION['last_activity'] = time();
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid credentials";
        }
    } else {
        $error = "Invalid credentials";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Admin Login</h2>
    <?php if(isset($error)) echo '<p style="color:red;">'.htmlspecialchars($error).'</p>'; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button name="login">Login</button>
    </form>
</div>
</body>
</html>