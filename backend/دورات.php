<?php
require_once 'db.php';

// Get user role and authentication status
$userRole = $_SESSION['userRole'] ?? null;
$authenticated = $_SESSION['authenticated'] ?? false;

// Check if user is authenticated and authorized
if (!$authenticated || ($userRole !== 'admin' && $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE')) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    $sql = 'SELECT * FROM دورات';
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $dorats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($dorats);
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// Handle POST request
if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = ['name', 'description'];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['error' => "Missing required field: $field"]);
            exit;
        }
        $data[$field] = trim($data[$field]);
    }

    $sql = 'INSERT INTO دورات (name, description) VALUES (:name, :description)';
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Dorate created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// Handle PUT request
if ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = ['id', 'name', 'description'];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['error' => "Missing required field: $field"]);
            exit;
        }
        $data[$field] = trim($data[$field]);
    }

    $sql = 'UPDATE دورات SET name = :name, description = :description WHERE id = :id';
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Dorate updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// Handle DELETE request
if ($method === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = ['id'];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['error' => "Missing required field: $field"]);
            exit;
        }
        $data[$field] = trim($data[$field]);
    }

    $sql = 'DELETE FROM دورات WHERE id = :id';
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Dorate deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => $e->getMessage()]);
    }
}