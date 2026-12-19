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
    <title>Bugatti</title>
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
        <h1 class="main-title">Bugatti</h1>

        <div class="models-container">
            <div class="model">
                <img src="cars/bug1.jpg" alt="Bugatti Chiron Super Sport 300+">
                <div class="model-details">
                    <h2>Bugatti Chiron Super Sport 300+</h2>
                    <ul>
                        <li><strong>Speed</strong>: 490 km/h</li>
                        <li><strong>Horsepower</strong>: 1577 hp </li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Luxury </strong></li>
                        <li><strong>Price</strong>: 3 900 000 $ </li>
                </div>
            </div>

            <div class="model">
                <img src="cars/bug2.jpg" alt="Bugatti Veyron 16.4 Super Sport">
                <div class="model-details">
                    <h2>Bugatti Veyron 16.4 Super Sport</h2>
                    <ul>
                        <li><strong>Speed</strong>: 431 km/h</li>
                        <li><strong>Horsepower</strong>: 1184 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Elegance</strong></li>
                        <li><strong>Price</strong>: 3 000 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bug3.jpg" alt="Bugatti Divo">
                <div class="model-details">
                    <h2>Bugatti Divo</h2>
                    <ul>
                        <li><strong>Speed</strong>: 380 km/h</li>
                        <li><strong>Horsepower</strong>: 1479 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Extreme</strong></li>
                        <li><strong>Price</strong>: 5 800 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bug4.jpg" alt="Bugatti Centodieci">
                <div class="model-details">
                    <h2>Bugatti Centodieci</h2>
                    <ul>
                        <li><strong>Speed</strong>: 380 km/h</li>
                        <li><strong>Horsepower</strong>: 1577 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Luxury </strong></li>
                        <li><strong>Price</strong>: 9 000 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bug5.jpg" alt="Bugatti Chiron Pur Sport">
                <div class="model-details">
                    <h2>Bugatti Chiron Pur Sport</h2>
                    <ul>
                        <li><strong>Speed</strong>: 351 km/h </li>
                        <li><strong>Horsepower</strong>: 1479 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Extreme</strong></li>
                        <li><strong>Price</strong>: 900 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bug6.jpg" alt="Bugatti Veyron 16.4 Grand Sport Vitesse">
                <div class="model-details">
                    <h2>Bugatti Veyron 16.4 Grand Sport Vitesse</h2>
                    <ul>
                        <li><strong>Speed</strong>: 408 km/h</li>
                        <li><strong>Horsepower</strong>: 1183 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>:  2 500 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bug7.jpg" alt="Bugatti La Voiture Noire">
                <div class="model-details">
                    <h2>Bugatti La Voiture Noire</h2>
                    <ul>
                        <li><strong>Speed</strong>: 420 km/h</li>
                        <li><strong>Horsepower</strong>: 1479 hp </li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury Grand Tourer</strong></li>
                        <li><strong>Price</strong>: 18 000 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bug8.jpg" alt="Bugatti Chiron Sport">
                <div class="model-details">
                    <h2>Bugatti Chiron Sport</h2>
                    <ul>
                        <li><strong>Speed</strong>: 420 km/h</li>
                        <li><strong>Horsepower</strong>: 1479 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 1 500 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bug9.jpg" alt="Bugatti EB110 Super Sport">
                <div class="model-details">
                    <h2>Bugatti EB110 Super Sport</h2>
                    <ul>
                        <li><strong>Speed</strong>: 354 km/h</li>
                        <li><strong>Horsepower</strong>: 603 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Elegance</strong></li>
                        <li><strong>Price</strong>: 550 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/bug10.jpg" alt="Bugatti Veyron 16.4">
                <div class="model-details">
                    <h2>Bugatti Veyron 16.4</h2>
                    <ul>
                        <li><strong>Speed</strong>: 407 km/h</li>
                        <li><strong>Horsepower</strong>: 1001 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 2 000 000 $ </li>
                    </ul>
                </div>
            </div>

        </div>
    </main>
</body>
</html>