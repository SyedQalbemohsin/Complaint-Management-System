<?php
session_start();
include('db.php');
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$user_id = $_SESSION['user_id'];

// Jab user is page par aaye, to saari notifications ko "read" mark kar dein
mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE user_id = '$user_id'");

// Notifications fetch karein
$sql = "SELECT * FROM notifications WHERE user_id = '$user_id' ORDER BY created_at DESC";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
        <h2>Your Notifications</h2>
        <div class="list-group mt-3">
            <?php if(mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) { ?>
                    <div class="list-group-item">
                        <?php echo $row['message']; ?>
                        <small class="text-muted d-block"><?php echo $row['created_at']; ?></small>
                    </div>
            <?php } } else { ?>
                <p>No new notifications found.</p>
            <?php } ?>
        </div>
    </div>
</body>
</html>