<?php
include('config.php');  // Include the database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);  // Hash the password

    // Check if email already exists
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $error = "Email already exists!";
    } else {
        // Insert new user into the database
        $sql = "INSERT INTO users (first_name, last_name, email, password) 
                VALUES ('$first_name', '$last_name', '$email', '$password')";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: login.php");  // Redirect to login page after successful registration
            exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <style>
        /* Style CSS pour le formulaire */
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
            background-image: url('front/reg.jpg');
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .cover-box {
            position: relative;
            width: 400px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            padding: 20px;
            text-align: center;
            transition: box-shadow 0.5s ease, transform 0.3s ease;
        }

        .cover-box:hover {
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.6), 0 0 20px rgba(255, 255, 255, 0.3);
            transform: translateY(-10px);
        }

        .cover-box h2 {
            font-size: 1.8rem;
            color: white;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
        }

        .form-box {
            width: 100%;
        }

        .input-box {
            position: relative;
            width: 100%;
            margin: 20px 0;
        }

        .input-box ion-icon {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2rem;
        }

        .input-box input {
            width: 100%;
            height: 50px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            outline: none;
            padding: 0 15px 0 40px;
            font-size: 1rem;
            color: white;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .input-box input:focus {
            border-color: #e0e0e0;
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
        }

        .input-box label {
            position: absolute;
            top: 50%;
            left: 40px;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            transition: 0.3s;
            pointer-events: none;
        }

        .input-box input:focus ~ label,
        .input-box input:valid ~ label {
            top: -10px;
            font-size: 0.9rem;
            color: white;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: linear-gradient(45deg, #000000, #000000);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
            box-shadow: 0 8px 15px rgba(55, 55, 55, 0.3);
            transition: background 0.3s, transform 0.2s, box-shadow 0.3s;
        }

        .btn:hover {
            background: linear-gradient(45deg, #000000, #000000);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(66, 66, 66, 0.5);
        }
        .login-register {
            margin-top: 20px;
            font-size: 0.9rem;
            color: white;
        }

        .login-register a {
            color: #000000;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .login-register a:hover {
            color: #000000;
            text-decoration: underline;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: white;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="cover-box">
        <div class="form-box">
        <h2>REGISTER</h2>
        <form method="POST" action="register.php">
    <div class="input-box">
        <ion-icon name="person-outline"></ion-icon>
        <input type="text" name="first_name" required>
        <label>First-Name</label>
    </div>
    <div class="input-box">
        <ion-icon name="person-outline"></ion-icon>
        <input type="text" name="last_name" required>
        <label>Last-Name</label>
    </div>
    <div class="input-box">
        <ion-icon name="mail-outline"></ion-icon>
        <input type="email" name="email" required>
        <label>Email</label>
    </div>
    <div class="input-box">
        <ion-icon name="lock-closed-outline"></ion-icon>
        <input type="password" name="password" required>
        <label>Password</label>
    </div>
    <div class="remember">
        <input type="checkbox" id="terms" required>
        <label for="terms">Agree to terms & conditions</label>
    </div>
    <button type="submit" class="btn">Register</button>
    <div class="login-register">
        <p>Already have an account? <a href="login.php" class="register-link">Login</a></p>
    </div>
</form>

            
        </div>
    </div>
</body>
</html>

