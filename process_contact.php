<?php
session_start();
require_once 'config.php';


// Test response to check if it's sending valid JSON
$response = [
    'status' => 'success',
    'message' => 'This is a test response.'
];
header('Content-Type: application/json');
echo json_encode($response);



// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Initialize response array
$response = [
    'status' => 'error',
    'message' => '',
    'errors' => []
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize form data
    $name = isset($_POST['name']) ? sanitize_input($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
    $message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';
    
    // Validate inputs
    if (empty($name)) {
        $response['errors'][] = 'Name is required';
    }
    
    if (empty($email)) {
        $response['errors'][] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['errors'][] = 'Invalid email format';
    }
    
    if (empty($message)) {
        $response['errors'][] = 'Message is required';
    }
    
    // If no validation errors, proceed with storing data in the database
    if (empty($response['errors'])) {
        try {
            // Insert form data into the database
            $sql = "INSERT INTO contact_messages (name, email, message, created_at) 
                    VALUES (?, ?, ?, NOW())";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $email, $message]);
            
            
            // If the insert was successful, set response status to success
            $response['status'] = 'success';
            $response['message'] = 'Your message has been saved successfully!';
        } catch (PDOException $e) {
            // Log any database errors and send a generic error message
            error_log("Database error: " . $e->getMessage());
            $response['message'] = 'An error occurred while processing your request. Please try again later.';
        }
    } else {
        // If validation errors exist, set the response message accordingly
        $response['message'] = 'Please correct the errors in the form.';
    }
}

// Set the header to JSON
header('Content-Type: application/json');

// Ensure no unexpected output occurs before sending the response
ob_clean();  // Clear any unwanted output that might have been sent before

echo json_encode($response);
?>
