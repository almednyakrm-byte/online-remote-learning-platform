<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/students' => array(
        'GET' => 'getStudents',
        'POST' => 'createStudent',
    ),
    '/students/:id' => array(
        'GET' => 'getStudent',
        'PUT' => 'updateStudent',
        'DELETE' => 'deleteStudent',
    ),
);

// Get route
$match = null;
foreach ($routes as $route => $methods) {
    if (strpos($route, '/') === 0) {
        $route = ltrim($route, '/');
    }
    $parts = explode('/', $route);
    if (count($parts) == 1 && $parts[0] == 'students') {
        $match = $route;
        break;
    }
    if (count($parts) == 2 && $parts[0] == 'students' && $parts[1] == $_GET['id']) {
        $match = $route;
        break;
    }
}

// Get method
$method = $_SERVER['REQUEST_METHOD'];
if (!isset($match) || !isset($routes[$match][$method])) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Call method
$method = $routes[$match][$method];
$method();

// Helper functions
function getStudents() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM students');
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($students);
}

function getStudent() {
    global $db;
    $id = $_GET['id'];
    $stmt = $db->prepare('SELECT * FROM students WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$student) {
        http_response_code(404);
        echo json_encode(array('error' => 'Not Found'));
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($student);
}

function createStudent() {
    global $db;
    $name = trim($input['name']);
    $email = trim($input['email']);
    $role = trim($input['role']);
    if (empty($name) || empty($email) || empty($role)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Bad Request'));
        exit;
    }
    $stmt = $db->prepare('INSERT INTO students (name, email, role) VALUES (:name, :email, :role)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':role', $role);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Student created successfully'));
}

function updateStudent() {
    global $db;
    $id = $_GET['id'];
    $name = trim($input['name']);
    $email = trim($input['email']);
    $role = trim($input['role']);
    if (empty($name) || empty($email) || empty($role)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Bad Request'));
        exit;
    }
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('UPDATE students SET name = :name, email = :email, role = :role WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':role', $role);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Student updated successfully'));
}

function deleteStudent() {
    global $db;
    $id = $_GET['id'];
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('DELETE FROM students WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Student deleted successfully'));
}