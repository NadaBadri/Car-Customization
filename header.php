<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check login status
$isLoggedIn = isset($_SESSION['user_id']);

// Get current page for navigation highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
<head>
<style>
.icon{
    display: flex;
    margin-left: auto;
    gap: 10px;
}
    
.logo {
    display: flex;
    align-items: center;
}

.logo img {
    height: 10px;
    margin-right: 10px;
    margin-left: 15px;
}

.logo-name {
    font-size: 1rem;
    font-weight: bold;
    color: #000000;
    font-family: Poppins;
}

header{
    width: 1140px;
    max-width: 100%;
    margin: auto;
    height: 50px;
    display: flex;
    align-items:center;
    justify-content: space-between;
    position: relative;
    z-index: 100;
}
a{
    text-decoration: none;
}

nav {
    display: flex; 
    align-items: center;
}

header nav a{
    color: #ffffff;
    margin-right: 40px;
    font-size: 1rem;
    font-weight: bold;
    font-family: Poppins;
}

header nav .login {
    margin-left: 0; 
}
.logout {
    color: #ffffff;
    margin-left: 2px; 
    font-size: 1rem;
    font-weight: bold;
    font-family: Poppins;
}
.login {
    color: #ffffff;
    margin-left: auto; 
    font-size: 1rem;
    font-weight: bold;
    font-family: Poppins;
}    
</style>



<body>
    <header>
        <nav>
            <div>
                <a href="index.php">Home</a>
                <a href="brands.php">Brand</a>
                <a href="shop.php">Shop</a>
            </div>
        </nav>
              
                <?php if ($isLoggedIn): ?>
                    <a href="logout.php" class="logout">Logout</a>
                    <div class= "icon">
                    <a href="my_account.php" class="logo-name">My Account</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="login">Login</a>
                <?php endif; ?>
             
            
        
        
        <div class="logo">
            <img src="front/logo.png" alt="+AURA">
            <span class="logo-name">+AURA</span>
        </div>
    </header>