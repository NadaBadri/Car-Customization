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
    <title>Mercedes</title>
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
        <h1 class="main-title">Mercedes</h1>

        <div class="models-container">
            <div class="model">
                <img src="cars/maybach1.jpg" alt="Maybach S-Class">
                <div class="model-details">
                    <h2>Maybach S-Class</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 503 hp (S5800)</li>
                        <li><strong>Fuel</strong>: Gasoline or mild hybrid</li>
                        <li><strong>Luxury Interior</strong></li>
                        <li><strong>Price</strong>: 180 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/benz1.jpg" alt="Mercedes-Benz S-Class">
                <div class="model-details">
                    <h2>Mercedes-Benz S-Class</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 630 hp</li>
                        <li><strong>Fuel</strong>: Gasoline or Diesel</li>
                        <li><strong>Comfort & Technology</strong></li>
                        <li><strong>Price</strong>: 110 000 $</li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/amg3.jpg" alt="Mercedes-AMG S63 E Performance">
                <div class="model-details">
                    <h2>Mercedes-AMG S63 E Performance</h2>
                    <ul>
                        <li><strong>Speed</strong>: 290 km/h</li>
                        <li><strong>Horsepower</strong>: 802 hp</li>
                        <li><strong>Fuel</strong>: Gasoline + Hybrid Assist</li>
                        <li><strong>Ultra-Performance & Luxury</strong></li>
                        <li><strong>Price</strong>: 170 000 $</li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/maybach2.jpg" alt="Mercedes-Maybach GLS 600">
                <div class="model-details">
                    <h2>Mercedes-Maybach GLS 600</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 550 hp (V8 twin-turbo)</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Luxury & Comfort</strong></li>
                        <li><strong>Price</strong>: 160 000 $</li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/benz3.jpg" alt="Mercedes-Benz G-Class">
                <div class="model-details">
                    <h2>Mercedes-Benz G-Class</h2>
                    <ul>
                        <li><strong>Speed</strong>: 210-240 km/h </li>
                        <li><strong>Horsepower</strong>: 422 hp-585 hp</li>
                        <li><strong>Fuel</strong>: Gasoline, Diesel </li>
                        <li><strong>Off-road & Prestige</strong></li>
                        <li><strong>Price</strong>: 140 000 $</li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/benz4.jpg" alt="Mercedes-Benz E-Class Coupé">
                <div class="model-details">
                    <h2>Mercedes-Benz E-Class Coupé</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 197-435 hp</li>
                        <li><strong>Fuel</strong>: Gasoline, diesel, or plug-in hybrid</li>
                        <li><strong>Comfort & Stylish Sportiness</strong></li>
                        <li><strong>Price</strong>: 75 000 $</li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/amg1.jpg" alt="Mercedes-AMG GT 63 S 4-Door Coupé">
                <div class="model-details">
                    <h2>Mercedes-AMG GT 63 S 4-Door Coupé</h2>
                    <ul>
                        <li><strong>Speed</strong>: 315 km/h</li>
                        <li><strong>Horsepower</strong>: 639 hp (V8 twin-turbo)</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sport & Extreme Performance</strong></li>
                        <li><strong>Price</strong>: 160 000 $</li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/benz5.jpg" alt="Mercedes-Benz CLS">
                <div class="model-details">
                    <h2>Mercedes-Benz CLS</h2>
                    <ul>
                        <li><strong>Speed</strong>: 250 km/h</li>
                        <li><strong>Horsepower</strong>: 194-435 hp</li>
                        <li><strong>Fuel</strong>: Gasoline, diesel, or plug-in hybrid</li>
                        <li><strong>Comfort & Elegant Sportiness</strong></li>
                        <li><strong>Price</strong>: 75 000 $</li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/amg2.jpg" alt="Mercedes-AMG SL">
                <div class="model-details">
                    <h2>Mercedes-AMG SL</h2>
                    <ul>
                        <li><strong>Speed</strong>: 315 km/h</li>
                        <li><strong>Horsepower</strong>: 469-585 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sport & Driving Pleasure</strong></li>
                        <li><strong>Price</strong>: 140 000 $</li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/benz6.jpg" alt="Mercedes-Benz V-Class Van">
                <div class="model-details">
                    <h2>Mercedes-Benz V-Class Van</h2>
                    <ul>
                        <li><strong>Speed</strong>: 195-210 km/h</li>
                        <li><strong>Horsepower</strong>: 190-239 hp</li>
                        <li><strong>Fuel</strong>: Diesel</li>
                        <li><strong>VIP Comfort & Space</strong></li>
                        <li><strong>Price</strong>: 55 000 $</li>

                    </ul>
                </div>
            </div>

        </div>
    </main>
</body>
</html>
