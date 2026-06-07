<?php
session_start();
include('db.php');

// 1. Session Check (Agar user login nahi hai, to index.php par bhej do)
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// 2. Form Submit hone ka logic
if (isset($_POST['submit'])) {
    
    // User data uthao
    $user_id = $_SESSION['user_id'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Database mein insert karo
    $query = "INSERT INTO complaints (user_id, category, description, status) 
              VALUES ('$user_id', '$category', '$description', 'Pending')";
    
    if (mysqli_query($conn, $query)) {
        // Success: Alert dikhao aur dashboard par wapas le jao
        echo "<script>
                alert('Complaint Submitted Successfully!'); 
                window.location='dashboard.php';
              </script>";
    } else {
        // Error: Database error dikhao
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Agar koi direct is file ko open kare, to dashboard par bhej do
    header("Location: dashboard.php");
    exit();
}
?>