<?php
session_start();
include("dbconnect.php");

if($_GET['mod'] == 'login'){
    // Sanitize inputs
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $query = "SELECT username, pass FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verify password (for backward compatibility with old plain text passwords)
        if(password_verify($password, $user['pass']) || $password === $user['pass']) {
            // Password is correct - create session
            $_SESSION['username'] = $user['username'];
            $_SESSION['logged_in'] = true;

            // If password is plain text, update it to hashed version
            if($password === $user['pass']) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_query = "UPDATE users SET pass = ? WHERE username = ?";
                $update_stmt = mysqli_prepare($conn, $update_query);
                mysqli_stmt_bind_param($update_stmt, "ss", $hashed_password, $username);
                mysqli_stmt_execute($update_stmt);
                mysqli_stmt_close($update_stmt);
            }

            mysqli_stmt_close($stmt);
            header('location:showpic.php');
            exit();
        }
    }

    mysqli_stmt_close($stmt);
    header('location:wronglogin.php');
    exit();
}
?>