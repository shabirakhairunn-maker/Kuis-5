<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        session_start();

        $user = mysqli_fetch_assoc($result);

        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        header("Location: admin_dashboard.php");
        exit;

        echo "Login Berhasil";

    }else{
        echo "Email atau Password Salah";
    }
}
?>

<form method="POST">
    <label>Email</label>
    <input type="text" name="email"><br>

    <label>Password</label>
    <input type="password" name="password"><br>

    <button type="submit">Login</button>
</form>