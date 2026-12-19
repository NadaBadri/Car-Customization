<?php
session_start();  // Start a session

include('config.php');  // Include the database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if the email exists
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify the password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];  // Store user session
            header("Location: index.php");  // Redirect to dashboard.php
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "No user found with that email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <style>
        /* Your CSS code here */
        /* (Retain your original CSS, as it's already well-styled) */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #4d4343, #372323);
            background-image: url('front/login.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .cover-box {
            position: relative;
            width: 450px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 20px;
            text-align: center;
            transition: transform 0.4s, box-shadow 0.4s;
        }

        .cover-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.3);
        }

        .cover-box h2 {
            font-size: 1.8rem;
            color: white;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .form-box {
            width: 100%;
        }

        .input-box {
            position: relative;
            width: 100%;
            margin: 20px 0;
        }

        .input-box .icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            font-size: 1.2rem;
            pointer-events: none;
        }

        .input-box label {
            position: absolute;
            top: 50%;
            left: 45px;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            transition: 0.3s;
            pointer-events: none;
        }

        .input-box input {
            width: 100%;
            height: 50px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            outline: none;
            padding: 0 15px 0 45px;
            font-size: 1rem;
            color: white;
        }

        .input-box input:focus ~ label,
        .input-box input:valid ~ label {
            top: -10px;
            font-size: 0.9rem;
            color: white;
        }

        .input-box input:focus {
            border-color: white;
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: linear-gradient(45deg, #080000, #000000);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
            transition: background 0.3s, transform 0.2s;
        }

        .btn:hover {
            background: linear-gradient(45deg, #000000, #fffcfb);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(255, 87, 34, 0.3);
        }

        .login-register {
            margin-top: 20px;
            font-size: 0.9rem;
            color: white;
        }

        .login-register a {
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
        }

        .login-register a:hover {
            text-decoration: underline;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <div class="cover-box">
        <div class="form-box">
            <h2>Login</h2>
            <?php if (isset($error)): ?>
                <p style="color: red;"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <form method="POST" action="login.php">
                <div class="input-box">
                    <i class="fas fa-envelope icon"></i>
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <i class="fas fa-lock icon"></i>
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <button type="submit" class="btn">Login</button>
                <div class="login-register">
                   <p>Don't have an account? <a href="register.php" class="register-link">Register</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
