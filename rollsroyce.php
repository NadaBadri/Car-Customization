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
    <title>Rolls-Royce</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

        body {
            font-size: 1rem;
            background-color: #000;
            color: #fff;
            font-family: Poppins;
            margin: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #111;
            padding: 1rem 2rem;
        }

       

        .nav {
            display: flex;
            gap: 2rem;
        }
        
        .nav a {
            color: #fff;
            text-decoration: none;
            font-size: 1rem;
            font-weight: bold;
            transition: color 0.3s;
        }
        
        .nav a:hover {
            color: #555241;
        }

        .main-title {
            text-align: center;
            font-size: 3rem;
            font-weight: bold;
            color: #fff;
            margin-top: 3rem;
        }

        .models-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
            padding: 2rem;
        }

        .model {
            background-color: #1a1a1a;
            border-radius: 15px;
            width: 22%;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(255, 215, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
        }

        .model:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(255, 215, 0, 0.3);
        }

        .model img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 3px solid rgb(76, 75, 72);
        }

        .model-details {
            padding: 1rem;
        }

        .model-details h2 {
            font-size: 1.4rem;
            color: #fff;
            margin-bottom: 0.5rem;
            font-family: 'Cormorant Garamond', serif;
            background-color: #111;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .model-details ul {
            list-style-type: none;
            padding: 0;
            color: #969486;
            font-size: 1rem;
        }

        .model-details ul li {
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
   

    <main>
        <h1 class="main-title">Rolls-Royce</h1>

        <div class="models-container">
            <div class="model">
                <img src="cars/rolli1.jpg" alt="Rolls-Royce Boat Tail">
                <div class="model-details">
                    <h2>Rolls-Royce Boat Tail</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 563 hp </li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Ultimate Luxury</strong></li>
                        <li><strong>Price</strong>: 200 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/rolli2.jpg" alt="Rolls-Royce Phantom">
                <div class="model-details">
                    <h2>Rolls-Royce Phantom</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 563 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Supreme Luxury</strong></li>
                        <li><strong>Price</strong>: 450 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/roll3.jpg" alt="Rolls-Royce Cullinan">
                <div class="model-details">
                    <h2>Rolls-Royce Cullinan</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 563 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury SUV</strong></li>
                        <li><strong>Price</strong>: 350 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/roll4.jpg" alt="Rolls-Royce Wraith">
                <div class="model-details">
                    <h2>Rolls-Royce Wraith</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 624 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 350 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/roll5.jpg" alt="Rolls-Royce Dawn">
                <div class="model-details">
                    <h2>Rolls-Royce Dawn</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h </li>
                        <li><strong>Horsepower</strong>: 563 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Luxury Convertible</strong></li>
                        <li><strong>Price</strong>: 350 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/rolli6.jpg" alt="Rolls-Royce Ghost">
                <div class="model-details">
                    <h2>Rolls-Royce Ghost</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 563 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Super Luxury</strong></li>
                        <li><strong>Price</strong>: 350 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/roll7.jpg" alt="Rolls-Royce Silver Shadow">
                <div class="model-details">
                    <h2>Rolls-Royce Silver Shadow</h2>
                    <ul>
                        <li><strong>Speed</strong>: 193 km/h</li>
                        <li><strong>Horsepower</strong>: 220 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Classic Luxury</strong></li>
                        <li><strong>Price</strong>: 35 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/roll8.jpg" alt="Rolls-Royce Silver Spur">
                <div class="model-details">
                    <h2>Rolls-Royce Silver Spur</h2>
                    <ul>
                        <li><strong>Speed</strong>: 209 km/h</li>
                        <li><strong>Horsepower</strong>: 250 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury Sedan</strong></li>
                        <li><strong>Price</strong>: 3 000 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/roll9.jpg" alt="Rolls-Royce Phantom Drophead Coupe">
                <div class="model-details">
                    <h2>Rolls-Royce Phantom Drophead Coupe</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 453 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury Convertible</strong></li>
                        <li><strong>Price</strong>: 400 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/roll10.jpg" alt="Rolls-Royce Silver Seraph">
                <div class="model-details">
                    <h2>Rolls-Royce Silver Seraph</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 322 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Classic Luxury</strong></li>
                        <li><strong>Price</strong>: 500 000 $ </li>
                    </ul>
                </div>
            </div>

        </div>
    </main>
</body>
</html>