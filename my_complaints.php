<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Complaints</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #1e293b; padding-bottom: 50px; }
        
        /* Navbar */
        .navbar { background-color: #0f172a !important; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        
        /* Main Container */
        .container { margin-top: 30px; }
        
        /* White Card */
        .card { 
            border: none; 
            border-radius: 20px; 
            background-color: #ffffff; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.3); 
            padding: 25px;
        }
        
        h2 { color: #ffffff; margin-bottom: 25px; font-weight: 600; }
        
        /* Table Styling */
        .table { background-color: transparent !important; color: #333; margin-top: 15px; }
        .table thead { background-color: #f8f9fa; color: #555; }
        .table-hover tbody tr:hover { background-color: #f1f7ff; }
        
        /* Back Button */
        .btn-secondary { background-color: #6c757d; border-radius: 10px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark p-3">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="dashboard.php">Back to Dashboard</a>
            <div class="navbar-nav">
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>My Complaints History</h2>
        
        <div class="card">
            <div class="mb-3">
                
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM complaints WHERE user_id = '$user_id' ORDER BY id DESC";
                        $res = mysqli_query($conn, $sql);
                        
                        if (mysqli_num_rows($res) > 0) {
                            while($row = mysqli_fetch_assoc($res)) {
                                $badge = ($row['status'] == 'Resolved') ? 'bg-success' : 'bg-warning text-dark';
                                echo "<tr>
                                        <td class='fw-bold'>".htmlspecialchars($row['id'])."</td>
                                        <td>".htmlspecialchars($row['category'])."</td>
                                        <td>".htmlspecialchars($row['description'])."</td>
                                        <td><span class='badge $badge'>".htmlspecialchars($row['status'])."</span></td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center text-muted'>No complaints found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>