
<?php
session_start();
require_once 'config.php';

// Include the header
include 'header.php';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>+Aura</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

        body {
            background-color: #000;
            color: #fff;
            font-family: Poppins;
            margin: 0;
            padding: 0;
            font-family: Poppins;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #111;
            padding: 1rem 2rem;
            font-family: Poppins;
            font-weight: bold;
        }
        
        
        
        .nav {
            display: flex;
            gap: 2rem;
        }
        
        .nav a {
            color: #fff;
            text-decoration: none;
            font-size: 1rem;
            
            transition: color 0.3s;
        }
        
        .nav a:hover {
            color: #555241;
        }
        
        .title {
            text-align: center;
            font-size: 3rem;
            margin-top: 2rem;
            font-family: 'Poppins', serif;
            color: #dfddd1;
        }
        
        .brands-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
            padding: 2rem;
        }
        
        .brand {
            background-color: #1a1a1a;
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
            width: 22%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(255, 215, 0, 0.1);
        }
        
        .brand:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(255, 215, 0, 0.3);
        }
        
        .brand img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-bottom: 3px solid rgb(76, 75, 72);
        }
        
        .brand h2 {
            padding: 0.5rem 0;
            font-size: 1.2rem;
            background-color: #111;
            color: #969486;
            font-family: 'Cormorant Garamond', serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
   

    <h1 class="title">Brands</h1>

    <main class="brands-container">
        <div class="brand" onclick="window.open('koenigsegg.php', '_blank')">
            <img src="front/koenigsegg.jpg" alt="Koenigsegg">
            <h2>Koenigsegg</h2>
        </div>
        <div class="brand" onclick="window.open('maserati.php', '_blank')">
            <img src="front/maserati.jpg" alt="Maserati">
            <h2>Maserati</h2>
        </div>
        <div class="brand" onclick="window.open('bugatti.php', '_blank')">
            <img src="front/bugattti.jpg" alt="Bugatti">
            <h2>Bugatti</h2>
        </div>
        <div class="brand" onclick="window.open('rollsroyce.php', '_blank')">
            <img src="front/rollsroyce.jpg" alt="Rolls Royce">
            <h2>Rolls Royce</h2>
        </div>
        <div class="brand" onclick="window.open('cadillac.php', '_blank')">
            <img src="front/cadilllac.jpg" alt="Cadillac">
            <h2>Cadillac</h2>
        </div>
        <div class="brand" onclick="window.open('jaguar.php', '_blank')">
            <img src="front/jaguuar.jpg" alt="Jaguar">
            <h2>Jaguar</h2>
        </div>
        <div class="brand" onclick="window.open('bentley.php', '_blank')">
            <img src="front/bentley.jpg" alt="Bentley">
            <h2>Bentley</h2>
        </div>
        <div class="brand" onclick="window.open('astonmartin.php', '_blank')">
            <img src="front/astonmartin.jpg" alt="Aston Martin">
            <h2>Aston Martin</h2>
        </div>
        <div class="brand" onclick="window.open('bmw.php', '_blank')">
            <img src="front/bmw.jpg" alt="BMW">
            <h2>BMW</h2>
        </div>
        <div class="brand" onclick="window.open('mercedes.php', '_blank')">
            <img src="front/mercedes.jpg" alt="Mercedes">
            <h2>Mercedes</h2>
        </div>
    </main>
</body>
</html>
