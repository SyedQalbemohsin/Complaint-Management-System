<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Complaints</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Dark Page Background */
        body { font-family: 'Poppins', sans-serif; background-color: #1e2a38; }
        
        /* Navbar */
        .navbar { background-color: #34495e !important; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        
        /* WHITE CARD */
        .card { 
            border: none; 
            border-radius: 20px; 
            background-color: #ffffff; 
            color: #333; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        /* Table Styling */
        .table { background-color: transparent !important; color: #333; }
        .table thead { background-color: #f8f9fa; color: #555; }
        .table-hover tbody tr:hover { background-color: #f1f7ff; }
        
        /* Buttons */
        .btn-back { background-color: #7f8c8d; color: white; border-radius: 25px; }
        .btn-sm { border-radius: 20px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark mb-5">
        <div class="container">
            <span class="navbar-brand h1 fw-bold">Manage Complaints</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="mb-4">
            <a href="admin.php" class="btn btn-back">&laquo; Back to Dashboard</a>
        </div>

        <div class="card p-4">
            <h5 class="mb-4">Action Center</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM complaints ORDER BY id DESC";
                        $result = mysqli_query($conn, $sql);
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                <td class='fw-bold'>#{$row['id']}</td>
                                <td>{$row['category']}</td>
                                <td>{$row['description']}</td>
                                <td>{$row['status']}</td>
                                <td>
                                    <a href='update-status.php?id={$row['id']}' class='btn btn-sm btn-primary'>Mark Resolved</a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>