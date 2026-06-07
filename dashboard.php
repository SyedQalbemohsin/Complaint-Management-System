<?php
session_start();
include('db.php'); // Database connection

if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$userName = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'User';
$user_id = $_SESSION['user_id'];

// Notification logic
$unread_query = mysqli_query($conn, "SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = '$user_id' AND is_read = 0");
$unread_data = mysqli_fetch_assoc($unread_query);
$unread_count = $unread_data['unread_count'];

// Stats Logic
$total_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE user_id = '$user_id'");
$pending_q = mysqli_query($conn, "SELECT COUNT(*) as pending FROM complaints WHERE user_id = '$user_id' AND status='Pending'");
$resolved_q = mysqli_query($conn, "SELECT COUNT(*) as resolved FROM complaints WHERE user_id = '$user_id' AND status='Resolved'");

$total = mysqli_fetch_assoc($total_q)['total'];
$pending = mysqli_fetch_assoc($pending_q)['pending'];
$resolved = mysqli_fetch_assoc($resolved_q)['resolved'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { display: flex; min-height: 100vh; background: #1e293b; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: #0f172a; color: white; padding-top: 20px; flex-shrink: 0; }
        .sidebar h4 { text-align: center; margin-bottom: 30px; color: #ecf0f1; font-size: 1.2rem; }
        
        .sidebar a { color: #cbd5e1; text-decoration: none; display: block; padding: 15px 25px; transition: all 0.4s ease; border-left: 5px solid transparent; }
        .sidebar a:hover { background: #1e293b; color: white; border-left: 5px solid #38bdf8; padding-left: 30px; }
        
        .main-content { flex-grow: 1; padding: 30px; }
        .card-stats { border-radius: 15px; border: none; padding: 25px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); color: white; }
        .card-total { background: #0d6efd; }
        .card-pending { background: #ffc107; color: #000; }
        .card-resolved { background: #198754; }
        
        .notification-bell { position: relative; cursor: pointer; font-size: 1.5rem; margin-right: 25px; color: #fff; }
        
        /* White Card Style for System Status */
        .status-card { background: #ffffff !important; border-radius: 15px; padding: 30px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4><i class="fas fa-clipboard-list me-2"></i> CMS Panel</h4>
        <hr class="mx-3">
        <a href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="submit_complaint.php"><i class="fas fa-plus-circle me-2"></i> Submit New Complaint</a>
        <a href="my_complaints.php"><i class="fas fa-list-ul me-2"></i> My Complaints</a>
        <a href="my-complain.php"><i class="fas fa-search me-2"></i> Search Complaints</a>
        <a href="profile.php"><i class="fas fa-user-edit me-2"></i> Edit Profile</a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-white">Welcome, <?php echo htmlspecialchars($userName); ?></h2>
            <div class="d-flex align-items-center">
                <a href="notifications.php" class="notification-bell text-decoration-none">
                    <i class="fas fa-bell"></i>
                    <?php if($unread_count > 0) { ?>
                        <span class="badge bg-danger position-absolute" style="font-size: 0.6rem; top: -5px; right: -5px;"><?php echo $unread_count; ?></span>
                    <?php } ?>
                </a>
                <a href="logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4"><div class="card-stats card-total"><h5>Total Complaints</h5><h3><?php echo $total; ?></h3></div></div>
            <div class="col-md-4"><div class="card-stats card-pending"><h5>Pending</h5><h3><?php echo $pending; ?></h3></div></div>
            <div class="col-md-4"><div class="card-stats card-resolved"><h5>Resolved</h5><h3><?php echo $resolved; ?></h3></div></div>
        </div>
        
        <div class="status-card">
            <h4 class="text-dark">System Status</h4>
            <p class="text-muted">Complaint Management System is Up to Date. Feel free to register your complaints.</p>
        </div>
    </div>
</body>
</html>