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
    <title>Cadillac</title>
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
        <h1 class="main-title">Cadillac</h1>

        <div class="models-container">
            <div class="model">
                <img src="cars/cad1.jpg" alt="Cadillac Escalade">
                <div class="model-details">
                    <h2>Cadillac Escalade</h2>
                    <ul>
                        <li><strong>Speed</strong>: 180 km/h</li>
                        <li><strong>Horsepower</strong>: 420 hp </li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Luxury SUV</strong></li>
                        <li><strong>Price</strong>: 80 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/cad2.jpg" alt="Cadillac CT6">
                <div class="model-details">
                    <h2>Cadillac CT6</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 404 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury Sedan</strong></li>
                        <li><strong>Price</strong>: 75 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/cad3.jpg" alt="Cadillac V-Series CT4-V">
                <div class="model-details">
                    <h2>Cadillac V-Series CT4-V</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 325 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 75 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/cad4.jpg" alt="Cadillac V-Series CT5-V">
                <div class="model-details">
                    <h2>Cadillac V-Series CT5-V</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 355 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 50 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/cad5.jpg" alt="Cadillac XT5">
                <div class="model-details">
                    <h2>Cadillac XT5</h2>
                    <ul>
                        <li><strong>Speed</strong>: 209 km/h </li>
                        <li><strong>Horsepower</strong>: 310 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury SUV</strong></li>
                        <li><strong>Price</strong>: 60 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/cad6.jpg" alt="Cadillac XTS">
                <div class="model-details">
                    <h2>Cadillac XTS</h2>
                    <ul>
                        <li><strong>Speed</strong>: 209 km/h</li>
                        <li><strong>Horsepower</strong>: 304 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury Sedan</strong></li>
                        <li><strong>Price</strong>: 55 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/cad7.jpg" alt="Cadillac ATS-V">
                <div class="model-details">
                    <h2>Cadillac ATS-V</h2>
                    <ul>
                        <li><strong>Speed</strong>: 304 km/h</li>
                        <li><strong>Horsepower</strong>: 464 hp </li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Performance</strong></li>
                        <li><strong>Price</strong>: 65 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/cad8.jpg" alt="Cadillac SRX">
                <div class="model-details">
                    <h2>Cadillac SRX</h2>
                    <ul>
                        <li><strong>Speed</strong>: 209 km/h</li>
                        <li><strong>Horsepower</strong>: 308 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury SUV</strong></li>
                        <li><strong>Price</strong>: 90 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/cad9.jpg" alt="Cadillac Lyriq">
                <div class="model-details">
                    <h2>Cadillac Lyriq</h2>
                    <ul>
                        <li><strong>Speed</strong>: 190 km/h</li>
                        <li><strong>Horsepower</strong>: 340 hp</li>
                        <li><strong>Fuel</strong>: Electric</li>
                        <li><strong>Luxury SUV</strong></li>
                        <li><strong>Price</strong>: 60 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/cad10.jpg" alt="Cadillac Eldorado">
                <div class="model-details">
                    <h2>Cadillac Eldorado</h2>
                    <ul>
                        <li><strong>Speed</strong>: 193 km/h</li>
                        <li><strong>Horsepower</strong>: 345 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Classic Luxury</strong></li>
                        <li><strong>Price</strong>: 100 000 $ </li>
                    </ul>
                </div>
            </div>

        </div>
    </main>
</body>
</html>