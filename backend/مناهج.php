<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate input (none required for GET)
    $validationErrors = array();

    // Sanitize input (none required for GET)
    $sanitizedInput = array();

    // Prepare SQL query
    $sql = "SELECT * FROM مناهج";

    // Execute query
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    // Fetch results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Output results
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($results);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input (required: name, description)
    $validationErrors = array();
    if (!isset($inputData['name']) || !isset($inputData['description'])) {
        $validationErrors[] = 'name and description are required';
    }

    // Sanitize input
    $sanitizedInput = array(
        'name' => filter_var($inputData['name'], FILTER_SANITIZE_STRING),
        'description' => filter_var($inputData['description'], FILTER_SANITIZE_STRING)
    );

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $sql = "INSERT INTO مناهج (name, description) VALUES (:name, :description)";

    // Execute query
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $sanitizedInput['name']);
    $stmt->bindParam(':description', $sanitizedInput['description']);
    $stmt->execute();

    // Output result
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Manhaj created successfully'));
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate input (required: id, name, description)
    $validationErrors = array();
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['description'])) {
        $validationErrors[] = 'id, name and description are required';
    }

    // Sanitize input
    $sanitizedInput = array(
        'id' => filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT),
        'name' => filter_var($inputData['name'], FILTER_SANITIZE_STRING),
        'description' => filter_var($inputData['description'], FILTER_SANITIZE_STRING)
    );

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $sql = "UPDATE مناهج SET name = :name, description = :description WHERE id = :id";

    // Execute query
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $sanitizedInput['id']);
    $stmt->bindParam(':name', $sanitizedInput['name']);
    $stmt->bindParam(':description', $sanitizedInput['description']);
    $stmt->execute();

    // Output result
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Manhaj updated successfully'));
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate input (required: id)
    $validationErrors = array();
    if (!isset($inputData['id'])) {
        $validationErrors[] = 'id is required';
    }

    // Sanitize input
    $sanitizedInput = array(
        'id' => filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT)
    );

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $sql = "DELETE FROM مناهج WHERE id = :id";

    // Execute query
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $sanitizedInput['id']);
    $stmt->execute();

    // Output result
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Manhaj deleted successfully'));
    exit;
}

// Output error
http_response_code(405);
header('Content-Type: application/json');
echo json_encode(array('error' => 'Method not allowed'));
exit;