<?php
// Start the session to store user data
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, send a JSON response with their status
    header('Content-Type: application/json');
    echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to select the user
        $stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        // Fetch the user data
        $user = $stmt->fetch();

        // Check if the user exists and the password is correct
        if ($user && password_verify($password, $user['password'])) {
            // If the password is correct, log the user in and send a JSON response
            $_SESSION['user_id'] = $user['id'];
            header('Content-Type: application/json');
            echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
            exit;
        } else {
            // If the password is incorrect, send a JSON response with an error message
            header('Content-Type: application/json');
            echo json_encode(array('status' => 'error', 'message' => 'Invalid username or password'));
            exit;
        }
    } else {
        // If the username or password is missing, send a JSON response with an error message
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Missing username or password'));
        exit;
    }
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are unique
        $stmt = $db->prepare('SELECT * FROM users WHERE username = :username OR email = :email');
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        // Check if the user already exists
        if ($stmt->fetch()) {
            // If the user already exists, send a JSON response with an error message
            header('Content-Type: application/json');
            echo json_encode(array('status' => 'error', 'message' => 'Username or email already taken'));
            exit;
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare the SQL query to insert the user
        $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->execute();

        // Send a JSON response with a success message
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'success', 'message' => 'User created successfully'));
        exit;
    } else {
        // If the username, email, or password is missing, send a JSON response with an error message
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Missing username, email, or password'));
        exit;
    }
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session and send a JSON response with a success message
    session_destroy();
    header('Content-Type: application/json');
    echo json_encode(array('status' => 'success', 'message' => 'Logged out successfully'));
    exit;
}

// If no action is specified, send a JSON response with an error message
header('Content-Type: application/json');
echo json_encode(array('status' => 'error', 'message' => 'Invalid action'));
exit;