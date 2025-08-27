<?php

// ----------------------------------------------------
// DATABASE CONNECTION SETTINGS
// REPLACE THESE WITH YOUR OWN DATABASE CREDENTIALS
// ----------------------------------------------------
$servername = "localhost";
$username = "root"; // Default for XAMPP, MAMP, WAMP
$password = ""; // Default for XAMPP, MAMP, WAMP
$dbname = "club_literise"; // The name you chose in Step 2

// ----------------------------------------------------
// CREATE CONNECTION
// ----------------------------------------------------
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if connection was successful
if ($conn->connect_error) {
    // Return an error response
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit();
}

// ----------------------------------------------------
// GET FORM DATA AND SANITIZE INPUTS
// ----------------------------------------------------
// Use ternary operator to check if POST variables are set
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$mobile = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';

// ----------------------------------------------------
// VALIDATE INPUTS
// ----------------------------------------------------
if (empty($name) || empty($email) || empty($mobile)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
    exit();
}

// ----------------------------------------------------
// INSERT DATA INTO THE DATABASE
// Use prepared statements for security against SQL injection
// ----------------------------------------------------
$sql = "INSERT INTO members (name, email, mobile) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $mobile);

if ($stmt->execute()) {
    // Success: Return a JSON response
    echo json_encode(['success' => true, 'message' => 'Thank you for your interest! We\'ll be in touch soon.']);
} else {
    // Error: Return a JSON response
    echo json_encode(['success' => false, 'message' => 'There was an error submitting the form. Please try again.']);
}

// Close statement and connection
$stmt->close();
$conn->close();

?>