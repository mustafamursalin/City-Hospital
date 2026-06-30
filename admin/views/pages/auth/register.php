<?php
require_once 'models/user.class.php';
require_once 'models/role.class.php';

$roles = Role::readAll();
$error = '';
$success = '';

if (isset($_POST['btn-register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];

    global $db;
    $check = $db->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        $error = 'Email already registered. Please login.';
    } else {
        $user = new User(null, $name, $email, $password, $role_id);
        $res = $user->register();

        if (is_numeric($res)) {
            $success = 'Registration successful! <a href="login">Login now</a>';
        } else {
            $error = $res;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - City Hospital</title>
    <!-- Trezo Template CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Google Fonts (Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <style>
        /* =============================================
           REGISTER PAGE - TREZO STYLE
           ============================================= */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .register-container {
            max-width: 460px;
            width: 100%;
        }
        .register-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px 35px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }
        .register-logo {
            text-align: center;
            margin-bottom: 28px;
        }
        .register-logo img {
            width: 64px;
            height: auto;
            margin-bottom: 6px;
        }
        .register-logo h3 {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
        }
        .register-logo p {
            color: #8a8a8a;
            font-size: 14px;
            margin-top: 4px;
            margin-bottom: 0;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group .label {
            display: block;
            font-weight: 500;
            font-size: 13px;
            color: #1a1a1a;
            margin-bottom: 6px;
            letter-spacing: 0.3px;
        }
        .form-group .form-control {
            height: 52px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            padding: 0 16px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
            width: 100%;
            color: #1a1a1a;
        }
        .form-group .form-control:focus {
            border-color: #4936f5;
            box-shadow: 0 0 0 3px rgba(73, 54, 245, 0.10);
            outline: none;
        }
        .form-group .form-control::placeholder {
            color: #b0b0b0;
            font-weight: 400;
        }
        /* Select dropdown arrow fix */
        .form-group select.form-control {
            appearance: auto;
        }
        .btn-register {
            height: 52px;
            width: 100%;
            background: #4936f5;
            color: #ffffff;
            font-weight: 600;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: 'Inter', sans-serif;
        }
        .btn-register:hover {
            background: #3a2bc4;
        }
        .btn-register .material-symbols-outlined {
            font-size: 22px;
        }
        .auth-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #5a5a5a;
        }
        .auth-link a {
            color: #4936f5;
            text-decoration: none;
            font-weight: 500;
        }
        .auth-link a:hover {
            text-decoration: underline;
        }
        .alert {
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            margin-bottom: 18px;
        }
        .alert-success {
            background-color: #e6f9ed;
            color: #0a8f4a;
            border: 1px solid #b8e6cc;
        }
        .alert-success a {
            color: #0a8f4a;
            font-weight: 600;
            text-decoration: underline;
        }
        .alert-danger {
            background-color: #fde8e8;
            color: #d93025;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <!-- Logo -->
            <div class="register-logo">
                <img src="assets/images/logo-icon.png" alt="City Hospital Logo">
                <h3>City Hospital</h3>
                <p>Create a new account</p>
            </div>

            <!-- Success / Error Messages -->
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST">
                <div class="form-group">
                    <label class="label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label class="label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label class="label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>

                <button type="submit" name="btn-register" class="btn-register">
                    <span class="material-symbols-outlined">person_add</span> Register
                </button>
            </form>

            <div class="auth-link">
                Already have an account? <a href="login">Sign In</a>
            </div>
        </div>
    </div>
</body>
</html>