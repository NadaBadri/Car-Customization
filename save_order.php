<?php 
session_start();  
require_once 'config.php';
header('Content-Type: application/json');

// Connexion verification
if (!isset($_SESSION['user_id'])) {     
    echo json_encode([         
        'success' => false,         
        'message' => 'Please log in to save your configuration',         
        'redirect' => 'login.php'     
    ]);     
    exit; 
}  

// POST method verification 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {     
    // Récupération et nettoyage des données
    $user_id = $_SESSION['user_id'];
    $brand_id = $conn->real_escape_string($_POST['brand']);     
    $model_id = $conn->real_escape_string($_POST['model']);     
    $color_id = $conn->real_escape_string($_POST['color']);     
    $material_id = $conn->real_escape_string($_POST['material']);     
    $glass_id = $conn->real_escape_string($_POST['glass']);     
        
    // add user_id
    $sql = "INSERT INTO orders (user_id, brand_id, model_id, color_id, material_id, glass_id) 
            VALUES ('$user_id', '$brand_id', '$model_id', '$color_id', '$material_id', '$glass_id')";
        
    if ($conn->query($sql) === TRUE) {         
        echo json_encode(['success' => true]);     
    } else {         
        echo json_encode([
            'success' => false, 
            'message' => 'Database error: ' . $conn->error
        ]);     
    } 
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>