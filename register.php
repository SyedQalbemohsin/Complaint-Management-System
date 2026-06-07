<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Complaint Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            margin: 0; padding: 0; height: 100vh; 
            display: flex; align-items: center; justify-content: center; 
            background: url('background.jpg.jpeg') no-repeat center center fixed; 
            background-size: cover; 
            font-family: 'Segoe UI', sans-serif; 
        }
        
        /* Glassmorphism Container for Register Page */
        .register-container { 
            width: 900px; 
            background: rgba(255, 255, 255, 0.2); 
            backdrop-filter: blur(15px); 
            padding: 80px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); 
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .form-control { 
            background: rgba(255, 255, 255, 0.7); 
            border: 1px solid rgba(255,255,255,0.3); 
            padding: 12px; 
            margin-bottom: 20px; 
        }
        
        .btn-primary { 
            padding: 12px; 
            font-weight: 600; 
            background: #6f42c1; 
            border: none; 
        }
        
        .btn-primary:hover { background: #5a32a3; }
        
        h3 { text-align: center; margin-bottom: 25px; color: #000; font-weight: bold; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        
        .login-link { text-align: center; margin-top: 15px; color: #000; }
        .login-link a { color: #000; text-decoration: underline; font-weight: bold; }
    </style>
</head>
<body>

<div class="register-container">
    <h3>Create Account</h3>
    <form action="process_register.php" method="POST">
        <input type="text" name="fullname" class="form-control" placeholder="FULL NAME" required>
        <input type="email" name="email" class="form-control" placeholder="EMAIL ADDRESS" required>
        <input type="password" name="password" class="form-control" placeholder="PASSWORD" required>
        <button type="submit" name="register" class="btn btn-primary w-100">REGISTER</button>
    </form>
    
    <div class="login-link">
        <p>Already have an account? <a href="index.php">Login Here</a></p>
    </div>
</div>

</body>
</html>