<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Complaint</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #1e293b; padding: 50px; }
        
        .card { 
            border: none; 
            border-radius: 20px; 
            background-color: #ffffff; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.3); 
            max-width: 800px; 
            margin: auto;
        }
        
        h2 { color: #333; font-weight: 600; margin-bottom: 20px; }
        
        .form-control { border-radius: 10px; border: 1px solid #ddd; padding: 12px; }
        
        /* Buttons */
        .btn-primary { background-color: #0d6efd; border-radius: 10px; padding: 10px 20px; font-weight: 600; }
        .btn-secondary { background-color: #6c757d; border-radius: 10px; padding: 10px 20px; font-weight: 600; }
        .btn-primary:hover { background-color: #0b5ed7; }
        .btn-secondary:hover { background-color: #5a6268; }
    </style>
</head>
<body>
    <div class="card p-4">
        <div class="mb-3">
            <a href="dashboard.php" class="btn btn-secondary btn-sm">&laquo; Back to Dashboard</a>
        </div>
        
        <h2>Submit New Complaint</h2>
        <form action="process_complaint.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Submit Complaint</button>
        </form>
    </div>
</body>
</html>