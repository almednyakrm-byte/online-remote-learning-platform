<?php

// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Check if the user is trying to register
    if ($action == 'register') {
        // Check if the required fields are filled
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Check if the username and email are valid
            if (preg_match('/^[a-zA-Z0-9]+$/', $username) && preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
                // Check if the username and email are not already taken
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
                $stmt->bind_param("ss", $username, $email);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    // If the username or email is already taken, return an error response
                    $response = array(
                        'status' => 'error',
                        'message' => 'Username or email already taken'
                    );
                    echo json_encode($response);
                    exit;
                }

                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert the user into the database
                $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $username, $email, $hashed_password);
                $stmt->execute();

                // Return a success response
                $response = array(
                    'status' => 'success',
                    'message' => 'User registered successfully'
                );
                echo json_encode($response);
                exit;
            } else {
                // If the username or email is invalid, return an error response
                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid username or email'
                );
                echo json_encode($response);
                exit;
            }
        } else {
            // If the required fields are not filled, return an error response
            $response = array(
                'status' => 'error',
                'message' => 'Please fill in all fields'
            );
            echo json_encode($response);
            exit;
        }
    }

    // Check if the user is trying to login
    elseif ($action == 'login') {
        // Check if the required fields are filled
        if (isset($_POST['username']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Check if the username is valid
            if (preg_match('/^[a-zA-Z0-9]+$/', $username)) {
                // Check if the username exists in the database
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    // Get the user's details from the database
                    $user = $result->fetch_assoc();

                    // Check if the password is correct
                    if (password_verify($password, $user['password'])) {
                        // Log the user in
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $username;

                        // Return a success response
                        $response = array(
                            'status' => 'success',
                            'message' => 'User logged in successfully'
                        );
                        echo json_encode($response);
                        exit;
                    } else {
                        // If the password is incorrect, return an error response
                        $response = array(
                            'status' => 'error',
                            'message' => 'Incorrect password'
                        );
                        echo json_encode($response);
                        exit;
                    }
                } else {
                    // If the username does not exist, return an error response
                    $response = array(
                        'status' => 'error',
                        'message' => 'Username does not exist'
                    );
                    echo json_encode($response);
                    exit;
                }
            } else {
                // If the username is invalid, return an error response
                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid username'
                );
                echo json_encode($response);
                exit;
            }
        } else {
            // If the required fields are not filled, return an error response
            $response = array(
                'status' => 'error',
                'message' => 'Please fill in all fields'
            );
            echo json_encode($response);
            exit;
        }
    }

    // If the action is neither 'register' nor 'login', return an error response
    else {
        $response = array(
            'status' => 'error',
            'message' => 'Invalid action'
        );
        echo json_encode($response);
        exit;
    }
}

// If the user is trying to logout, destroy the session
if (isset($_GET['logout'])) {
    session_destroy();
    $response = array(
        'status' => 'success',
        'message' => 'User logged out successfully'
    );
    echo json_encode($response);
    exit;
}

// If the user is not logged in, return a JSON response with their status
$response = array(
    'status' => 'logged_out'
);
echo json_encode($response);
exit;