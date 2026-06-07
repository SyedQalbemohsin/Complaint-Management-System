<?php
session_start();
include('db.php');

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Database se user dhundhein
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    // Password check (Plain text comparison)
    if ($user && ($password == $user['password'])) {
        
        // 1. Session Reset: Purane sessions ko clear karke naya start karein
        // Yeh ensure karta hai ke koi purana admin/user session na bacha ho
        session_unset(); 
        session_destroy();
        session_start();
        
        // 2. Naye Session variables set karein
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['fullname'] = $user['fullname'];

        // 3. Role ke hisab se redirection
        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    } else {
        // Invalid login handling
        echo "<script>alert('Invalid email or password'); window.location='index.php';</script>";
        exit();
    }
} else {
    // Agar koi direct file access kare to index.php par bhej dein
    header("Location: index.php");
    exit();
}
?>