<?php
session_start();
include 'db.php';

// Access Control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Complaint se user_id fetch karein
    $fetch_user = mysqli_query($conn, "SELECT user_id FROM complaints WHERE id = '$id'");
    
    if (mysqli_num_rows($fetch_user) > 0) {
        $row = mysqli_fetch_assoc($fetch_user);
        $user_id = $row['user_id'];

        // 2. Status update karein (Directly set 'Resolved')
        $query = "UPDATE complaints SET status = 'Resolved' WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            // 3. Notification insert karein
            $message = "Your Complaint bearing ID: $id has been resolved.";
            $notify_sql = "INSERT INTO notifications (user_id, message, is_read) 
                           VALUES ('$user_id', '$message', 0)";
            
            mysqli_query($conn, $notify_sql);

            echo "<script>
                    alert('Status Updated to Resolved and Notification Sent!'); 
                    window.location='manage-complaints.php';
                  </script>";
        } else {
            echo "Error updating status: " . mysqli_error($conn);
        }
    }
} else {
    header("Location: manage-complaints.php");
    exit();
}
?>