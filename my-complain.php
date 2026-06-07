<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$sql = "SELECT * FROM complaints WHERE user_id = '$user_id'";
if (!empty($search)) {
    $sql .= " AND (category LIKE '%$search%' OR description LIKE '%$search%')";
}
$sql .= " ORDER BY id DESC";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Complaints</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #1e293b; padding-bottom: 50px; }
        
        /* Container and Card */
        .container { margin-top: 30px; }
        .card { 
            border: none; 
            border-radius: 20px; 
            background-color: #ffffff; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.3); 
            padding: 25px;
        }
        
        h3 { color: #ffffff; margin-bottom: 25px; font-weight: 600; }
        
        /* Form Inputs */
        .form-control { border-radius: 10px; border: 1px solid #ddd; padding: 12px; margin-bottom: 20px; }
        
        /* Table Styling */
        .table { background-color: transparent !important; color: #333; margin-top: 15px; }
        .table thead { background-color: #f8f9fa; color: #555; }
        .table-hover tbody tr:hover { background-color: #f1f7ff; }
        
        /* Button */
        .btn-secondary { background-color: #6c757d; border-radius: 10px; padding: 8px 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h3>Search Complaints By Category</h3>
        
        <div class="card">
            <div class="mb-4">
                <a href="dashboard.php" class="btn btn-secondary">&laquo; Back to Dashboard</a>
            </div>

            <form method="GET">
                <input type="text" name="search" class="form-control" placeholder="Search complaints by category or description..." value="<?php echo htmlspecialchars($search); ?>">
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['category']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td><?php echo $row['status']; ?></td>
                            <td><?php echo ($row['created_at']) ? date('d-m-Y', strtotime($row['created_at'])) : 'N/A'; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>