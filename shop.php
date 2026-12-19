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
    <title>Luxury Cars Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow-x: hidden;
            background: linear-gradient(to bottom, #000000, #000000);
            color: #eee;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            min-height: 100vh;
        }
        .logo {
       display: flex;
       align-items: center;
    }

.logo img {
    height: 10px;
    margin-right: 10px;
}

.logo-name {
    font-size: 1rem;
    font-weight: bold;
    color: #000000;
    font-family: Poppins;
}
        .shop-header {
            width: 100%;
            padding: 20px;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .shop-header nav {
            max-width: 1140px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .shop-header nav a {
            color: #ffffff;
            margin-left: 40px;
            font-size: 1rem;
            text-decoration: none;
            transition: color 0.3s;
        }
        .shop-header nav a:hover {
            color: #007bff;
        }
        .shop-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .shop-title {
            font-size: 2.5rem;
            margin-bottom: 50px;
            text-align: center;
            font-weight: 700;
            background: linear-gradient(45deg, #d9b99b, #e7c27d);
            -webkit-background-clip: text;
           -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .options-container {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding: 10px 0;
        }
        /* Model Options */
        .model-section {
            max-width: 1200px;
            margin: 50px auto;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 15px;
            padding: 20px;
        }
        .model-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }
        .model-select {
            min-width: 200px;
            flex-shrink: 0;
        }
        .model-select label {
            display: block;
            font-weight: bold;
            font-size: 1rem;
            margin-bottom: 8px;
            background: linear-gradient(45deg, #d9b99b, #e7c27d);
            -webkit-background-clip: text;
           -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .model-select select {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            color: #f5f4f4;
            cursor: pointer;
            outline: none;
            transition: all 0.3s ease;
        }
        .model-select select:hover {
            background-color: rgba(0, 0, 0, 0);   
        }
        .model-select select:focus {
            background-color: rgba(0, 0, 0, 0.5); /* Darker background when focused */
            border-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.2);
            color: #fff; 
        }
       
        .color-section {
            max-width: 1200px;
            margin: 50px auto;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 15px;
            padding: 20px;
        }
        .color-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }
        .color-select {
            min-width: 200px;
            flex-shrink: 0;
        }
        .color-select label {
            display: block;
            font-weight: bold;
            font-size: 1rem;
            margin-bottom: 8px;
            background: linear-gradient(45deg, #d9b99b, #e7c27d);
            -webkit-background-clip: text;
           -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .color-select select {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            color: #f5f4f4;
            cursor: pointer;
            outline: none;
            transition: all 0.3s ease;
        }
        .color-select select:hover {
            background-color: rgba(0, 0, 0, 0);   
        }
        .color-select select:focus {
            background-color: rgba(0, 0, 0, 0.5); 
            border-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.2);
            color: #fff; 
        }

       
        .model-section {
            max-width: 1200px;
            margin: 50px auto;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 15px;
            padding: 20px;
        }
        .model-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }
        .model-select {
            min-width: 200px;
            flex-shrink: 0;
        }
        .model-select label {
            display: block;
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 8px;
            background: linear-gradient(45deg, #d9b99b, #e7c27d);
            -webkit-background-clip: text;
           -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .model-select select {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            color: #f5f4f4;
            cursor: pointer;
            outline: none;
            transition: all 0.3s ease;
        }
        .model-select select:hover {
            background-color: rgba(0, 0, 0, 0);   
        }
        .model-select select:focus {
            background-color: rgba(0, 0, 0, 0.5); /* Darker background when focused */
            border-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.2);
            color: #fff; /* Ensure text stays visible */
        }
        /* Material Options */
        .material-section {
            max-width: 1200px;
            margin: 50px auto;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 15px;
            padding: 20px;
        }
        .material-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }
        .material-select {
            min-width: 200px;
            flex-shrink: 0;
        }
        .material-select label {
            display: block;
            font-weight: bold;
            font-size: 1rem;
            margin-bottom: 8px;
            background: linear-gradient(45deg, #d9b99b, #e7c27d);
            -webkit-background-clip: text;
           -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .material-select select {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            color: #f5f4f4;
            cursor: pointer;
            outline: none;
            transition: all 0.3s ease;
        }
        .material-select select:hover {
            background-color: rgba(0, 0, 0, 0);   
        }
        .material-select select:focus {
            background-color: rgba(0, 0, 0, 0.5); /* Darker background when focused */
            border-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.2);
            color: #fff; /* Ensure text stays visible */
        }

        /* Glass Options */
        .glass-section {
            max-width: 1200px;
            margin: 50px auto;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 15px;
            padding: 20px;
        }
        .glass-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }
        .glass-select {
            min-width: 200px;
            flex-shrink: 0;
        }
        .glass-select label {
            display: block;
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 8px;
            background: linear-gradient(45deg, #d9b99b, #e7c27d);
            -webkit-background-clip: text;
           -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .glass-select select {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            color: #f5f4f4;
            cursor: pointer;
            outline: none;
            transition: all 0.3s ease;
        }
        .glass-select select:hover {
            background-color: rgba(0, 0, 0, 0);   
        }
        .glass-select select:focus {
            background-color: rgba(0, 0, 0, 0.5); /* Darker background when focused */
            border-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.2);
            color: #fff; /* Ensure text stays visible */
        }

        .btn-container {
            text-align: center;
            margin-top: 40px;
        }

        .btn {
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 30px;
            background: linear-gradient(45deg, #007bff, #00bfff);
            color: #fff;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.4);
        }
        /*carroussel on brand's logos */    
        .brand-section {
            max-width: 1200px;
            margin: 50px auto;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 15px;
            padding: 20px;
        }

        .brand-container {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .brand-select {
            min-width: 200px;
            flex-shrink: 0;
        }

        .brand-select label {
            display: block;
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 8px;
            background: linear-gradient(45deg, #d9b99b, #e7c27d);
            -webkit-background-clip: text;
           -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .brand-select select {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            color: #f5f4f4;
            cursor: pointer;
            outline: none;
            transition: all 0.3s ease;
        }

        .brand-select select:hover {
            background-color: rgba(0, 0, 0, 0);
            
        }

        .brand-select select:focus {
            background-color: rgba(0, 0, 0, 0.5); /* Darker background when focused */
            border-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.2);
            color: #fff; /* Ensure text stays visible */
        } 

        .logo-container {
            flex-grow: 1;
            overflow: hidden;
            position: relative;
            height: 100px;
        }
        .logo-track {
            display: flex;
            animation: scroll 20s linear infinite;
            width: calc(150px * 14);
        }
        .logo-slide {
            width: 150px;
            height: 100px;
            flex-shrink: 0;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }
        .logo-slide img {
            max-width: 80%;
            height: auto;
            
            transition: all 0.3s ease;
        }

        .logo-slide:hover img {
            filter: brightness(1) invert(0);
        }
        /* Add these styles to your existing CSS */
.logo-slide {
    position: relative;
    width: 150px;
    height: 100px;
    flex-shrink: 0;
    padding: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease;
    cursor: pointer;
}

.logo-slide .overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 8px;
    backdrop-filter: blur(4px);
}

.logo-slide:hover .overlay {
    opacity: 1;
}

.overlay-content {
    text-align: center;
    color: #fff;
    padding: 10px;
}

.option-name {
    font-size: 0.9rem;
    font-weight: bold;
    margin-bottom: 5px;
    background: linear-gradient(45deg, #d9b99b, #e7c27d);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.option-price {
    font-size: 1rem;
    color: #ffffff;
    font-weight: 600;
}

        @keyframes scroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(calc(-150px * 5));
            }
        }
</style>
</head>
<body>


    <div class="shop-container">
        <h1 class="shop-title">Customize Your Luxury Car</h1>
        
        <form id="customization-form" method="POST" action="save_order.php">
            <!-- Brand Section -->
            <div class="brand-section">
                <div class="brand-container">
                    <div class="brand-select">
                        <label for="brand">Select Brand</label>
                        <select name="brand" id="brand" required>
                            <option value="">Choose a brand</option>
                            <?php
                            $sql = "SELECT id, name FROM brands";
                            $result = $conn->query($sql);
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="logo-container">
                        <div class="logo-track">
                        <div class="logo-slide">
                            <img src="brands/mercedes.jpg" alt="Mercedes">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/bmw.jpg" alt="BMW">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/aston.jpg" alt="Aston Martin">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/jaguar.jpg" alt="Jaguar">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/bugatti.jpg" alt="Bugatti">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/koe.jpg" alt="Koenigsegg">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/bentley.jpg" alt="Bentley">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/maserati.jpg" alt="Maserati">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/rr.jpg" alt="Rolls Royce">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/cadillac.jpg" alt="Cadillac">
                        </div>
    
                        <!-- Duplicate logos for seamless loop -->
                        <div class="logo-slide">
                            <img src="brands/mercedes.jpg" alt="Mercedes">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/bmw.jpg" alt="BMW">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/aston.jpg" alt="Aston Martin">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/jaguar.jpg" alt="Jaguar">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/bugatti.jpg" alt="Bugatti">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/koe.jpg" alt="Koenigsegg">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/bentley.jpg" alt="Bentley">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/maserati.jpg" alt="Maserati">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/rr.jpg" alt="Rolls Royce">
                        </div>
                        <div class="logo-slide">
                            <img src="brands/cadillac.jpg" alt="Cadillac">
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Model Section -->
            <div class="model-section">
                <div class="model-container">
                    <div class="model-select">
                        <label for="model">Select model</label>
                        <select name="model" id="model" required>
                            <option value="">Select a model</option>
                            
                        </select>
                    </div>
                    <div class="logo-container">
                        <div class="logo-track">
                           
                            <div class="logo-slide">
                            <img src="models/mercedes.jpg" alt="Mercedes">
                        </div>
                        <div class="logo-slide">
                            <img src="models/bmw.jpg" alt="BMW">
                        </div>
                        <div class="logo-slide">
                            <img src="models/ston.jpg" alt="Aston Martin">
                        </div>
                        <div class="logo-slide">
                            <img src="models/jaguar.jpg" alt="Jaguar">
                        </div>
                        <div class="logo-slide">
                            <img src="models/bugatti.jpg" alt="Bugatti">
                        </div>
                        <div class="logo-slide">
                            <img src="models/koe.jpg" alt="Koenigsegg">
                        </div>
                        <div class="logo-slide">
                            <img src="models/bentley.jpg" alt="Bentley">
                        </div>
                        <div class="logo-slide">
                            <img src="models/masrati.jpg" alt="Maserati">
                        </div>
                        <div class="logo-slide">
                            <img src="models/rr.jpg" alt="Rolls Royce">
                        </div>
                        <div class="logo-slide">
                            <img src="models/cadillac.jpg" alt="Cadillac">
                        </div>
    
                        
                        <img src="models/mercedes.jpg" alt="Mercedes">
                        </div>
                        <div class="logo-slide">
                            <img src="models/bmw.jpg" alt="BMW">
                        </div>
                        <div class="logo-slide">
                            <img src="models/ston.jpg" alt="Aston Martin">
                        </div>
                        <div class="logo-slide">
                            <img src="models/jaguar.jpg" alt="Jaguar">
                        </div>
                        <div class="logo-slide">
                            <img src="models/bugatti.jpg" alt="Bugatti">
                        </div>
                        <div class="logo-slide">
                            <img src="models/koe.jpg" alt="Koenigsegg">
                        </div>
                        <div class="logo-slide">
                            <img src="models/bentley.jpg" alt="Bentley">
                        </div>
                        <div class="logo-slide">
                            <img src="models/masrati.jpg" alt="Maserati">
                        </div>
                        <div class="logo-slide">
                            <img src="models/rr.jpg" alt="Rolls Royce">
                        </div>
                        <div class="logo-slide">
                            <img src="models/cadillac.jpg" alt="Cadillac">
                        </div>
                    </div>
                </div>
            </div>
        </div>      
            <!-- Color Section -->
            <div class="color-section">
                <div class="color-container">
                    <div class="color-select">
                        <label for="color">Select Color</label>
                        <select name="color" id="color" required>
                            <option value="">Choose a color</option>
                            <?php
                            $sql = "SELECT id, name FROM options WHERE type = 'color'";
                            $result = $conn->query($sql);
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="logo-container">
                        <div class="logo-track">
                            <div class="logo-slide">
                            <img src="colors/midnight.jpg" alt="Midnight Blue">
                            <div class="overlay">
                              <div class="overlay-content">
                                <div class="option-name">Midnight Blue</div>
                                <div class="option-price">$500</div>
                              </div>
                            </div>
                        </div>
                        <div class="logo-slide">
                            <img src="colors/white.jpg" alt="Pearl White">
                            <div class="overlay">
                             <div class="overlay-content">
                              <div class="option-name">Pearl White</div>
                                 <div class="option-price">$700
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="logo-slide">
                            <img src="colors/black.jpg" alt="Mica Black">
                            <div class="overlay">
                            <div class="overlay-content">
                              <div class="option-name">Mica Black</div>
                              <div class="option-price">$600</div>
                           </div>
                              </div>
                        </div>
                        <div class="logo-slide">
                            <img src="colors/gold.jpg" alt="Champagne Gold">
                            <div class="overlay">
                                     <div class="overlay-content">
                                      <div class="option-name">Champagne Gold</div>
                                       <div class="option-price">$750</div>
                                    </div>
                             </div>
                        </div>
                        <div class="logo-slide">
                            <img src="colors/silver.jpg" alt="Bespoke Silver">
                            <div class="overlay">
                                 <div class="overlay-content">
                                 <div class="option-name">Bespoke Silver</div>
                             <div class="option-price">$650</div>
                           </div>
                             </div>
                        </div>
                        
                        <div class="logo-slide">
                            <img src="colors/midnight.jpg" alt="Midnight Blue">
                            <div class="overlay">
                              <div class="overlay-content">
                                <div class="option-name">Midnight Blue</div>
                                <div class="option-price">$500</div>
                              </div>
                            </div>
                        </div>
                        <div class="logo-slide">
                            <img src="colors/white.jpg" alt="Pearl White">
                            <div class="overlay">
                             <div class="overlay-content">
                              <div class="option-name">Pearl White</div>
                                 <div class="option-price">$700
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="logo-slide">
                            <img src="colors/black.jpg" alt="Mica Black">
                            <div class="overlay">
                            <div class="overlay-content">
                              <div class="option-name">Mica Black</div>
                              <div class="option-price">$600</div>
                           </div>
                              </div>
                        </div>
                        <div class="logo-slide">
                            <img src="colors/gold.jpg" alt="Champagne Gold">
                            <div class="overlay">
                                     <div class="overlay-content">
                                      <div class="option-name">Champagne Gold</div>
                                       <div class="option-price">$750</div>
                                    </div>
                             </div>
                        </div>
                        <div class="logo-slide">
                            <img src="colors/silver.jpg" alt="Bespoke Silver">
                            <div class="overlay">
                                 <div class="overlay-content">
                                 <div class="option-name">Bespoke Silver</div>
                             <div class="option-price">$650</div>
                           </div>
                             </div>
                        </div>
                       
                    </div>
                </div>
            </div>
            </div>
            <!-- Material Section -->
            <div class="material-section">
                <div class="material-container">
                    <div class="material-select">
                        <label for="material">Select material</label>
                        <select name="material" id="material" required>
                            <option value="">Choose a material</option>
                            <?php
                            $sql = "SELECT id, name FROM options WHERE type = 'material'";
                            $result = $conn->query($sql);
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="logo-container">
                        <div class="logo-track">
                            <div class="logo-slide">
                            <img src="materials/leather.jpg" alt="Leather">
                            <div class="overlay">
                              <div class="overlay-content">
                              <div class="option-name">Leather</div>
                             <div class="option-price">$2500</div>
                          </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="materials/alcantra.jpg" alt="Alcantra">
                            <div class="overlay">
                              <div class="overlay-content">
                            <div class="option-name">Alcantara</div>
                           <div class="option-price">$2000</div>
                          </div>
                           </div>
                        </div>
                        <div class="logo-slide">
                            <img src="materials/fabric.jpg" alt="Fabric">
                            <div class="overlay">
                             <div class="overlay-content">
                              <div class="option-name">Fabric</div>
                              <div class="option-price">$800</div>
                            </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="materials/vinyl.jpg" alt="Vinyl">
                            <div class="overlay">
                             <div class="overlay-content">
                              <div class="option-name">Vinyl</div>
                            <div class="option-price">$1200</div>
                          </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="materials/mesh.jpg" alt="Mesh">
                            <div class="overlay">
                             <div class="overlay-content">
                            <div class="option-name">Mesh</div>
                            <div class="option-price">$1000</div>
                          </div>
                         </div>
                        </div>
                        
                        <div class="logo-slide">
                            <img src="materials/leather.jpg" alt="Leather">
                            <div class="overlay">
                              <div class="overlay-content">
                              <div class="option-name">Leather</div>
                             <div class="option-price">$2500</div>
                          </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="materials/alcantra.jpg" alt="Alcantra">
                            <div class="overlay">
                              <div class="overlay-content">
                            <div class="option-name">Alcantara</div>
                           <div class="option-price">$2000</div>
                          </div>
                           </div>
                        </div>
                        <div class="logo-slide">
                            <img src="materials/fabric.jpg" alt="Fabric">
                            <div class="overlay">
                             <div class="overlay-content">
                              <div class="option-name">Fabric</div>
                              <div class="option-price">$800</div>
                            </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="materials/vinyl.jpg" alt="Vinyl">
                            <div class="overlay">
                             <div class="overlay-content">
                              <div class="option-name">Vinyl</div>
                            <div class="option-price">$1200</div>
                          </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="materials/mesh.jpg" alt="Mesh">
                            <div class="overlay">
                             <div class="overlay-content">
                            <div class="option-name">Mesh</div>
                            <div class="option-price">$1000</div>
                          </div>
                         </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Glass Section -->
            <div class="glass-section">
                <div class="glass-container">
                    <div class="glass-select">
                        <label for="glass">Select glass</label>
                        <select name="glass" id="glass" required>
                            <option value="">Choose a glass</option>
                            <?php
                            $sql = "SELECT id, name FROM options WHERE type = 'glass'";
                            $result = $conn->query($sql);
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="logo-container">
                        <div class="logo-track">
                            <div class="logo-slide">
                            <img src="glass/laminated.jpg" alt="Laminated">
                            <div class="overlay">
                              <div class="overlay-content">
                              <div class="option-name">Laminated Glass</div>
                              <div class="option-price">$300</div>
                           </div>
                          </div>
                        </div>
                        <div class="logo-slide">
                            <img src="glass/tempered.jpg" alt="Tempered">
                            <div class="overlay">
                            <div class="overlay-content">
                            <div class="option-name">Tempered Glass</div>
                             <div class="option-price">$200</div>
                              </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="glass/tinted.jpg" alt="Tinted"> <div class="overlay">
                             <div class="overlay-content">
                            <div class="option-name">Tinted Glass</div>
                            <div class="option-price">$300</div>
                           </div>
                          </div>
                        </div>
                        <div class="logo-slide">
                            <img src="glass/electro.jpg" alt="Electrochromatic(Smart)"> <div class="overlay">
                             <div class="overlay-content">
                           <div class="option-name">Electrochromatic (Smart) Glass</div>
                           <div class="option-price">$400</div>
                          </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="glass/uv.jpg" alt="UV-Filtering"> <div class="overlay">
                                <div class="overlay-content">
                                <div class="option-name">UV-Filtering Glass</div>
                                <div class="option-price">$350</div>
                            </div>
                          </div>
                        </div>
                      
                        <div class="logo-slide">
                            <img src="glass/laminated.jpg" alt="Laminated">
                            <div class="overlay">
                              <div class="overlay-content">
                              <div class="option-name">Laminated Glass</div>
                              <div class="option-price">$300</div>
                           </div>
                          </div>
                        </div>
                        <div class="logo-slide">
                            <img src="glass/tempered.jpg" alt="Tempered">
                            <div class="overlay">
                            <div class="overlay-content">
                            <div class="option-name">Tempered Glass</div>
                             <div class="option-price">$200</div>
                              </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="glass/tinted.jpg" alt="Tinted"> <div class="overlay">
                             <div class="overlay-content">
                            <div class="option-name">Tinted Glass</div>
                            <div class="option-price">$300</div>
                           </div>
                          </div>
                        </div>
                        <div class="logo-slide">
                            <img src="glass/electro.jpg" alt="Electrochromatic(Smart)"> <div class="overlay">
                             <div class="overlay-content">
                           <div class="option-name">Electrochromatic (Smart) Glass</div>
                           <div class="option-price">$400</div>
                          </div>
                         </div>
                        </div>
                        <div class="logo-slide">
                            <img src="glass/uv.jpg" alt="UV-Filtering"> <div class="overlay">
                                <div class="overlay-content">
                                <div class="option-name">UV-Filtering Glass</div>
                                <div class="option-price">$350</div>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            

            <div class="btn-container">
                <button type="submit" class="btn">Submit Configuration</button>
            </div>
        </form>
    </div>

    <script>
        // Select the logo track container
        const logoTrack = document.querySelector('.logo-track');
    
        // Function to reset the animation after it completes
        logoTrack.addEventListener('animationiteration', () => {
            logoTrack.style.animation = 'none';
            logoTrack.offsetHeight;
            logoTrack.style.animation = 'scroll 20s linear infinite';
        });

        // Handle brand change and model loading
        document.getElementById('brand').addEventListener('change', function() {
            let brandId = this.value;
            let modelSelect = document.getElementById('model');
            
            if(brandId) {
                modelSelect.innerHTML = '<option value="">Select a model</option>';
                
                fetch('get_models.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'brand_id=' + brandId
                })
                .then(response => response.json())
                .then(data => {
                    data.forEach(model => {
                        let option = document.createElement('option');
                        option.value = model.id;
                        option.textContent = model.name;
                        modelSelect.appendChild(option);
                    });
                });
            }
        });

        // Form submission handling
        document.getElementById('customization-form').addEventListener('submit', function(event) {
            event.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('save_order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Configuration saved successfully!');
                    window.location.href = 'shop.php?order_id=' + data.order_id;
                } else {
                    if (data.redirect) {
                        alert('Please log in to save your configuration');
                         window.location.href = data.redirect;    
                    } else {
                    alert('Error: ' + data.message);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving your configuration');
            });
        });
    </script>
</body>
</html>