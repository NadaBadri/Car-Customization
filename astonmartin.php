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
    <title>Aston Martin</title>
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
        <h1 class="main-title">Aston Martin</h1>

        <div class="models-container">
            <div class="model">
                <img src="cars/ast1.jpg" alt="Aston Martin DB11">
                <div class="model-details">
                    <h2>Aston Martin DB11</h2>
                    <ul>
                        <li><strong>Speed</strong>: 334 km/h</li>
                        <li><strong>Horsepower</strong>: 503 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Luxury Grand Tourer</strong></li>
                        <li><strong>Price</strong>: 205 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/ast2.jpg" alt="Aston Martin Vantage">
                <div class="model-details">
                    <h2>Aston Martin Vantage</h2>
                    <ul>
                        <li><strong>Speed</strong>: 314 km/h</li>
                        <li><strong>Horsepower</strong>: 503 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Coupe</strong></li>
                        <li><strong>Price</strong>: 140 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/ast3.jpg" alt="Aston Martin DBS Superleggera">
                <div class="model-details">
                    <h2>Aston Martin DBS Superleggera</h2>
                    <ul>
                        <li><strong>Speed</strong>: 339 km/h</li>
                        <li><strong>Horsepower</strong>: 715 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Hig-Performance Grand Tourer</strong></li>
                        <li><strong>Price</strong>: 316 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/ast4.jpg" alt="Aston Martin Rapide AMR">
                <div class="model-details">
                    <h2>Aston Martin Rapide AMR</h2>
                    <ul>
                        <li><strong>Speed</strong>: 330 km/h</li>
                        <li><strong>Horsepower</strong>: 580 hp </li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury Sport Sedan</strong></li>
                        <li><strong>Price</strong>: 240 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/ast5.jpg" alt="Aston Martin V12 Vantage S">
                <div class="model-details">
                    <h2>Aston Martin V12 Vantage S</h2>
                    <ul>
                        <li><strong>Speed</strong>: 330 km/h </li>
                        <li><strong>Horsepower</strong>: 565 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Coupe</strong></li>
                        <li><strong>Price</strong>: 130 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/ast6.jpg" alt="Aston Martin Vanquish S">
                <div class="model-details">
                    <h2>Aston Martin Vanquish S</h2>
                    <ul>
                        <li><strong>Speed</strong>: 323 km/h</li>
                        <li><strong>Horsepower</strong>: 595 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Luxury Sports Coupe</strong></li>
                        <li><strong>Price</strong>: 300 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/ast7.jpg" alt="Aston Martin DB9">
                <div class="model-details">
                    <h2>Aston Martin DB9</h2>
                    <ul>
                        <li><strong>Speed</strong>: 295 km/h</li>
                        <li><strong>Horsepower</strong>: 510 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury Grand Tourer</strong></li>
                        <li><strong>Price</strong>: 60 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/ast8.jpg" alt="Aston Martin DB5">
                <div class="model-details">
                    <h2>Aston Martin DB5</h2>
                    <ul>
                        <li><strong>Speed</strong>: 233 km/h</li>
                        <li><strong>Horsepower</strong>: 282 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Classic Luxury Coupe </strong></li>
                        <li><strong>Price</strong>: 190 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/ast9.jpg" alt="Aston Martin One-77">
                <div class="model-details">
                    <h2>Aston Martin One-77</h2>
                    <ul>
                        <li><strong>Speed</strong>: 354 km/h</li>
                        <li><strong>Horsepower</strong>: 750 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Exclusive Supercar</strong></li>
                        <li><strong>Price</strong>: 250 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/ast10.jpg" alt="Aston Martin Lagonda Taraf">
                <div class="model-details">
                    <h2>Aston Martin Lagonda Taraf</h2>
                    <ul>
                        <li><strong>Speed</strong>: 322 km/h</li>
                        <li><strong>Horsepower</strong>: 503 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Luxury Sedan</strong></li>
                        <li><strong>Price</strong>: 600 000 $ </li>
                    </ul>
                </div>
            </div>

        </div>
    </main>
</body>
</html>