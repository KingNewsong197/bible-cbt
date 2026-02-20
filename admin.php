<?php
session_start();

$admin_user = "Newsong";
$admin_pass = "@newsong1";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if($user == $admin_user && $pass == $admin_pass){
        $_SESSION['admin'] = true;
        header("Location: results.php");
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - St. James Bible Quiz</title>
</head>
<body>
<h2>Admin Login</h2>
<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>
</body>
</html>
