<?php
require_once 'config.php';

if(isset($_POST['brand_id'])) {
    $brand_id = $conn->real_escape_string($_POST['brand_id']);
    
    $sql = "SELECT id, name FROM models WHERE brand_id = '$brand_id'";
    $result = $conn->query($sql);
    
    $models = array();
    while($row = $result->fetch_assoc()) {
        $models[] = $row;
    }
    
    echo json_encode($models);
}
?>