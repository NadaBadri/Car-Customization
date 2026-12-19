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
    <title>Maserati</title>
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
        <h1 class="main-title">Maserati</h1>

        <div class="models-container">
            <div class="model">
                <img src="cars/mazi1.jpg" alt="Maserati Quattroporte Trofeo">
                <div class="model-details">
                    <h2>Maserati Quattroporte Trofeo</h2>
                    <ul>
                        <li><strong>Speed</strong>: 326 km/h</li>
                        <li><strong>Horsepower</strong>: 580 hp </li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Executive Luxury</strong></li>
                        <li><strong>Price</strong>: 125 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maz2.jpg" alt="Maserati Levante Trofeo">
                <div class="model-details">
                    <h2>Maserati Levante Trofeo</h2>
                    <ul>
                        <li><strong>Speed</strong>: 302 km/h</li>
                        <li><strong>Horsepower</strong>: 580 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Luxury and High Performance</strong></li>
                        <li><strong>Price</strong>: 155 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maz3.jpg" alt="Maserati Ghibli Trofeo">
                <div class="model-details">
                    <h2>Maserati Ghibli Trofeo</h2>
                    <ul>
                        <li><strong>Speed</strong>: 326 km/h</li>
                        <li><strong>Horsepower</strong>: 580 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 105 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maz4.jpg" alt="Maserati MC20">
                <div class="model-details">
                    <h2>Maserati MC20</h2>
                    <ul>
                        <li><strong>Speed</strong>: 325 km/h</li>
                        <li><strong>Horsepower</strong>: 621 hp </li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>High-Performance Sport</strong></li>
                        <li><strong>Price</strong>: 210 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maz5.jpg" alt="Maserati GranTurismo Trofeo">
                <div class="model-details">
                    <h2>Maserati GranTurismo Trofeo</h2>
                    <ul>
                        <li><strong>Speed</strong>: 300 km/h </li>
                        <li><strong>Horsepower</strong>: 454 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sport and Elegance</strong></li>
                        <li><strong>Price</strong>: 150 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maz6.jpg" alt="Maserati GranCabrio Sport">
                <div class="model-details">
                    <h2>Maserati GranCabrio Sport</h2>
                    <ul>
                        <li><strong>Speed</strong>: 288 km/h</li>
                        <li><strong>Horsepower</strong>: 450 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Open-Top Elegance</strong></li>
                        <li><strong>Price</strong>: 160 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maz7.jpg" alt="Maserati Quattroporte Modena">
                <div class="model-details">
                    <h2>Maserati Quattroporte Modena</h2>
                    <ul>
                        <li><strong>Speed</strong>: 270 km/h</li>
                        <li><strong>Horsepower</strong>: 424 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Executive luxury</strong></li>
                        <li><strong>Price</strong>: 100 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maz8.jpg" alt="Maserati Ghibli Modena">
                <div class="model-details">
                    <h2>Maserati Ghibli Modena</h2>
                    <ul>
                        <li><strong>Speed</strong>: 267 km/h</li>
                        <li><strong>Horsepower</strong>: 345 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Refined Luxury</strong></li>
                        <li><strong>Price</strong>: 80 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maz9.jpg" alt="Maserati GranTurismo MC Stradale">
                <div class="model-details">
                    <h2>Maserati GranTurismo MC Stradale</h2>
                    <ul>
                        <li><strong>Speed</strong>: 303 km/h</li>
                        <li><strong>Horsepower</strong>: 460 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sport-Focused Elegance</strong></li>
                        <li><strong>Price</strong>: 175 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maz10.jpg" alt="Maserati Levante Modena S">
                <div class="model-details">
                    <h2>Maserati Levante Modena S</h2>
                    <ul>
                        <li><strong>Speed</strong>: 264 km/h</li>
                        <li><strong>Horsepower</strong>: 424 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury and Comfort</strong></li>
                        <li><strong>Price</strong>: 85 000 $ </li>
                    </ul>
                </div>
            </div>

        </div>
    </main>
</body>
</html>