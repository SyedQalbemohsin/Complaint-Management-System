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
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Dark Page Background */
        body { font-family: 'Poppins', sans-serif; background-color: #1e2a38; }
        
        /* Navbar */
        .navbar { background-color: #34495e !important; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        
        /* WHITE CARD - Yahan aapne change maanga tha */
        .card { 
            border: none; 
            border-radius: 20px; 
            background-color: #ffffff; /* Poora card white */
            color: #333; /* Text dark color mein taake white par dikhe */
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        h2 { color: #ffffff !important; }
        
        /* Table Styling */
        .table { background-color: transparent !important; color: #333; }
        .table thead { background-color: #f8f9fa; color: #555; }
        .table-hover tbody tr:hover { background-color: #f1f7ff; }
        
        /* Button */
        .btn-custom { background-color: #3498db; color: white; border-radius: 25px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark mb-5">
        <div class="container">
            <span class="navbar-brand h1 fw-bold">Admin Portal</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Dashboard</h2>
            <a href="manage-complaints.php" class="btn btn-custom">Manage Complaints</a>
        </div>

        <div class="card p-4">
            <h5 class="mb-4">Recent Complaints</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM complaints ORDER BY id DESC";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                $status_class = ($row['status'] == 'Resolved') ? 'bg-success' : 'bg-warning text-dark';
                                echo "<tr>
                                    <td class='fw-bold'>#{$row['id']}</td>
                                    <td>{$row['category']}</td>
                                    <td>{$row['description']}</td>
                                    <td><span class='badge {$status_class}'>{$row['status']}</span></td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No complaints found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>