<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Complaint Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            margin: 0; padding: 0; height: 100vh; 
            display: flex; align-items: center; justify-content: center; 
            background: url('background.jpg.jpeg') no-repeat center center fixed; 
            background-size: cover; 
            font-family: 'Segoe UI', sans-serif; 
        }
        
        .login-container { 
            width: 900px; height: 550px; 
            /* Glassmorphism Container */
            background: rgba(255, 255, 255, 0.2); 
            backdrop-filter: blur(15px); 
            display: flex; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); 
            overflow: hidden; 
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Left Side: Form with Glass Effect */
        .form-side { 
            flex: 1; padding: 50px; display: flex; flex-direction: column; justify-content: center; 
            background: rgba(255, 255, 255, 0.4); 
        }
        
        /* Right Side: Dark Side */
        .info-side { 
            flex: 1; 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('background.jpg.jpeg'); 
            background-size: cover; background-position: center; 
            color: white; display: flex; flex-direction: column; 
            align-items: center; justify-content: center; text-align: center;
        }
        
        .form-control { background: rgba(255, 255, 255, 0.7); border: 1px solid rgba(255,255,255,0.3); padding: 12px; margin-bottom: 20px; }
        .btn-primary { padding: 12px; font-weight: 600; background: #6f42c1; border: none; }
        .btn-primary:hover { background: #5a32a3; }
        
        .btn-register { 
            border: 2px solid white; color: white; padding: 10px 30px; 
            border-radius: 50px; text-decoration: none; margin-top: 20px; 
        }
        .btn-register:hover { background: white; color: #333; }
        
        .extra-links { margin-top: 20px; font-size: 0.9rem; }
        .extra-links a { color: #6f42c1; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="login-container">
    <div class="form-side">
        <h3 class="mb-4">COMPLAINT MANAGEMENT SYSTEM</h3>
        <form action="process_login.php" method="POST">
            <input type="email" name="email" class="form-control" placeholder="EMAIL ADDRESS" required>
            <input type="password" name="password" class="form-control" placeholder="PASSWORD" required>
            <button type="submit" name="login" class="btn btn-primary w-100">LOG IN</button>
        </form>
        
        <div class="extra-links text-center">
           
        </div>
    </div>

    <div class="info-side">
        <h3>Don't have an Account?</h3>
        <p>Register here.</p>
        <a href="register.php" class="btn-register">REGISTER</a>
    </div>
</div>

</body>
</html>