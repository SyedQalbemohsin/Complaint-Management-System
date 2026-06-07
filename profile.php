<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Update Logic
if (isset($_POST['update'])) {
    $new_fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $new_email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_pass = isset($_POST['password']) ? mysqli_real_escape_string($conn, $_POST['password']) : '';
    
    if (!empty($new_pass)) {
        $query = "UPDATE users SET fullname='$new_fullname', email='$new_email', password='$new_pass' WHERE id='$user_id'";
    } else {
        $query = "UPDATE users SET fullname='$new_fullname', email='$new_email' WHERE id='$user_id'";
    }
    
    if (mysqli_query($conn, $query)) {
        $message = "Profile updated successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user_data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #1e293b; padding: 50px; }
        
        .card { 
            border: none; 
            border-radius: 20px; 
            background-color: #ffffff; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.3); 
            max-width: 600px; 
            margin: auto;
            padding: 30px;
        }
        
        h3 { color: #333; font-weight: 600; margin-bottom: 25px; }
        .form-control { border-radius: 10px; border: 1px solid #ddd; padding: 12px; }
        
        /* Buttons */
        .btn-primary { background-color: #0d6efd; border-radius: 10px; padding: 10px 20px; font-weight: 600; }
        .btn-secondary { background-color: #6c757d; border-radius: 10px; padding: 10px 20px; font-weight: 600; }
        
        .text-info { font-weight: 500; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Edit Profile</h3>
        <?php if($message) echo "<p class='text-info'>$message</p>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="fullname" class="form-control" value="<?php echo isset($user_data['fullname']) ? htmlspecialchars($user_data['fullname']) : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo isset($user_data['email']) ? htmlspecialchars($user_data['email']) : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter new password">
            </div>
            <button type="submit" name="update" class="btn btn-primary w-100 mb-2">Update Profile</button>
            <a href="dashboard.php" class="btn btn-secondary w-100">Back to Dashboard</a>
        </form>
    </div>
</body>
</html>