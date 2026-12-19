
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
    <title>Koenigsegg</title>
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
        <h1 class="main-title">Koenigsegg</h1>

        <div class="models-container">
            <div class="model">
                <img src="cars/koe1.jpg" alt="Koenigsegg Jesko Absolut">
                <div class="model-details">
                    <h2>Koenigsegg Jesko Absolut</h2>
                    <ul>
                        <li><strong>Speed</strong>: 531 km/h</li>
                        <li><strong>Horsepower</strong>: 1600 hp (S5800)</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Extreme</strong></li>
                        <li><strong>Price</strong>: 2 000 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/koe2.jpg" alt="Koenigsegg Regera">
                <div class="model-details">
                    <h2>Koenigsegg Regera</h2>
                    <ul>
                        <li><strong>Speed</strong>: 410 km/h</li>
                        <li><strong>Horsepower</strong>: 1500 hp</li>
                        <li><strong>Fuel</strong>: Gasoline (Hybrid)</li>
                        <li><strong>Luxury Performance</strong></li>
                        <li><strong>Price</strong>: 3 000 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/koe3.jpg" alt="Koenigsegg Agera RS">
                <div class="model-details">
                    <h2>Koenigsegg Agera RS</h2>
                    <ul>
                        <li><strong>Speed</strong>: 446 km/h</li>
                        <li><strong>Horsepower</strong>: 1160 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Extreme</strong></li>
                        <li><strong>Price</strong>: 2 000 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/koe4.jpg" alt="Koenigsegg Gemera">
                <div class="model-details">
                    <h2>Koenigsegg Gemera</h2>
                    <ul>
                        <li><strong>Speed</strong>: 402 km/h</li>
                        <li><strong>Horsepower</strong>: 1700 hp </li>
                        <li><strong>Fuel</strong>: Gasoline (Hybrid)</li>
                        <li><strong>Luxury Grand Tourer</strong></li>
                        <li><strong>Price</strong>: 1 700 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/koe5.jpg" alt="Koenigsegg One:1">
                <div class="model-details">
                    <h2>Koenigsegg One:1</h2>
                    <ul>
                        <li><strong>Speed</strong>: 439 km/h </li>
                        <li><strong>Horsepower</strong>: 1341 hp</li>
                        <li><strong>Fuel</strong>: Gasoline </li>
                        <li><strong>Sporty Extreme</strong></li>
                        <li><strong>Price</strong>: 2 850 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/koe6.jpg" alt="Koenigsegg CCX">
                <div class="model-details">
                    <h2>Koenigsegg CCX</h2>
                    <ul>
                        <li><strong>Speed</strong>: 400 km/h</li>
                        <li><strong>Horsepower</strong>: 806 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 1 800 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/koe7.jpg" alt="Koenigsegg Regera RS">
                <div class="model-details">
                    <h2>Koenigsegg Regera RS</h2>
                    <ul>
                        <li><strong>Speed</strong>: 410 km/h</li>
                        <li><strong>Horsepower</strong>: 1500 hp</li>
                        <li><strong>Fuel</strong>: Gasoline (Hybrid)</li>
                        <li><strong>Luxurious Performance</strong></li>
                        <li><strong>Price</strong>: 2 500 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/koe8.jpg" alt="Koenigsegg Agera R">
                <div class="model-details">
                    <h2>Koenigsegg Agera R</h2>
                    <ul>
                        <li><strong>Speed</strong>: 434 km/h</li>
                        <li><strong>Horsepower</strong>: 1160 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Extreme</strong></li>
                        <li><strong>Price</strong>: 2 000 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/koe9.jpg" alt="Koenigsegg CCX Edition">
                <div class="model-details">
                    <h2>Koenigsegg CCX Edition</h2>
                    <ul>
                        <li><strong>Speed</strong>: 400 km/h</li>
                        <li><strong>Horsepower</strong>: 806 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 2 000 000 $ </li>
                    </ul>
                </div>
            </div>

            <div class="model">
                <img src="cars/koe10.jpg" alt="Koenigsegg Trevita">
                <div class="model-details">
                    <h2>Koenigsegg Trevita</h2>
                    <ul>
                        <li><strong>Speed</strong>: 409 km/h</li>
                        <li><strong>Horsepower</strong>: 1000 hp</li>
                        <li><strong>Fuel</strong>: Gasoline</li>
                        <li><strong>Sporty Luxury</strong></li>
                        <li><strong>Price</strong>: 4 800 000 $ </li>
                    </ul>
                </div>
            </div>

        </div>
    </main>
</body>
</html>