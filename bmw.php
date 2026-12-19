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
    <title>BMW</title>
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
        <h1 class="main-title">BMW</h1>

        <div class="models-container">
            <div class="model">
                <img src="cars/bmw1.jpg" alt="BMW M5 CS">
                <div class="model-details">
                    <h2>BMW M5 CS</h2>
                    <ul>
                        <li><strong>Speed </strong>: 305 km/h</li>
                        <li><strong>Horsepower</strong>: 627 hp </li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty-adrenaline</strong></li>
                        <li><strong>Price</strong>: 140 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bmw2.jpg" alt="BMW M8 Competition Coupe">
                <div class="model-details">
                    <h2>BMW M8 Competition Coupe</h2>
                    <ul>
                        <li><strong>Speed</strong>: 304 km/h</li>
                        <li><strong>Horsepower</strong>: 617 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 130 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bmw3.jpg" alt="BMW 7 Series 760i xDrive">
                <div class="model-details">
                    <h2>BMW 7 Series 760i xDrive</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 536 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Ultimate Luxury</strong></li>
                        <li><strong>Price</strong>: 160 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bmw4.jpg" alt="BMW X7 M60i">
                <div class="model-details">
                    <h2>BMW X7 M60i</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 523 hp </li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury & Comfort</strong></li>
                        <li><strong>Price</strong>: 120 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bmw5.jpg" alt="BMW 8 Series Gran Coupe M850i xDrive">
                <div class="model-details">
                    <h2>BMW 8 Series Gran Coupe M850i xDrive</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h </li>
                        <li><strong>Horsepower</strong>: 523 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Luxury Sport</strong></li>
                        <li><strong>Price</strong>: 90 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bmw6.jpg" alt="MBMW Alpina B7">
                <div class="model-details">
                    <h2>BMW Alpina B7</h2>
                    <ul>
                        <li><strong>Speed</strong>: 330 km/h</li>
                        <li><strong>Horsepower</strong>: 600 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Refined Luxury</strong></li>
                        <li><strong>Price</strong>: 145 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bmw7.jpg" alt="BMW X5 M Competition">
                <div class="model-details">
                    <h2>BMW X5 M Competition</h2>
                    <ul>
                        <li><strong>Speed</strong>: 285 km/h</li>
                        <li><strong>Horsepower</strong>: 617 hp </li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Aggressive Sport </strong></li>
                        <li><strong>Price</strong>: 120 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bmw8.jpg" alt="BMW M550i xDrive Sedan">
                <div class="model-details">
                    <h2>MBMW M550i xDrive Sedan</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 523 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Balanced Luxury and Sport</strong></li>
                        <li><strong>Price</strong>: 75 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bmw9.jpg" alt="BMW Z4 M40i Roadster">
                <div class="model-details">
                    <h2>BMW Z4 M40i Roadster</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 382 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty and Fun</strong></li>
                        <li><strong>Price</strong>: 65 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bmw10.jpg" alt="BMW 4 Series Coupe M440i xDrive">
                <div class="model-details">
                    <h2>BMW 4 Series Coupe M440i xDrive</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 382 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Elegance</strong></li>
                        <li><strong>Price</strong>: 55 000 $ </li>
                    </ul>
                </div>
            </div>

        </div>
    </main>
</body>
</html>
