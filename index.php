<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NDA Asset System - Login</title>
    <link rel="icon" type="image/x-icon" href="assets/img/nda.logo.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --nda-green: #0B4F2E;
            --nda-light-green: #E8F5E9;
            --nda-white: #FFFFFF;
            --nda-dark: #333333;
        }
        
        body {
            background: linear-gradient(135deg, var(--nda-green) 0%, #1a4f2e 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: var(--nda-white);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }
        .login-card h3 {
            color: var(--nda-green);
            margin-bottom: 30px;
            text-align: center;
            font-weight: 600;
        }
        .btn-login {
            background: var(--nda-green);
            border: none;
            width: 100%;
            padding: 12px;
            font-weight: 600;
            color: white;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: #0a3e24;
            transform: translateY(-2px);
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--nda-green);
            box-shadow: 0 0 0 3px rgba(11,79,46,0.1);
        }
        .role-badge {
            background: var(--nda-light-green);
            color: var(--nda-green);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <img style="display: block; margin: 0 auto; width: 150px; height: 150px; border-radius: 20%;" src="assets/img/nda.logo.png" alt="NDA Logo" height="60">
            <h3 class="mt-3"><center> NDA Asset System</center></h3>
        </div>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                    if ($_GET['error'] == 1) echo " Invalid username or password!";
                    if ($_GET['error'] == 2) echo " Please login first!";
                    if ($_GET['error'] == 3) echo " Selected role does not match your account!";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>


        <?php if (isset($_GET['success']) && $_GET['success'] == 'logout'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                 You have been logged out successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'session_expired'): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
         Your session has expired due to inactivity. Please login again.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3"> 
                <label for="role" class="form-label">Login as</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="">-- Select your role --</option>
                    <option value="admin"> Admin </option>
                    <option value="it_support"> IT Support Officer</option>
                    <option value="employee"> Employee / Staff</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" 
                       placeholder="Enter your username" required autofocus>
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" 
                       placeholder="Enter your password" required>
            </div>
            
            <button type="submit" class="btn btn-login">Sign In</button>
        </form>
        
        <div class="mt-4 text-center text-muted">
            <span class="role-badge"> Admin: admin</span>
            <span class="role-badge"> IT Support: itsupport</span>
            <span class="role-badge"> Employee: john</span>
            <span class="role-badge"> Driver: driver1</span>
            <span class="role-badge"> Fleet: fleetmanager</span>
            <small class="d-block mt-2">All passwords: <strong>password123</strong></small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>