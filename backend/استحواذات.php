<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data from JSON body
$inputData = json_decode(file_get_contents('php://input'), true);

// Define CRUD operations
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Get all استحواذات
        getEsthawa3at();
        break;
    case 'POST':
        // Create new استحواذات
        createEsthawa3at();
        break;
    case 'PUT':
        // Update existing استحواذات
        updateEsthawa3at();
        break;
    case 'DELETE':
        // Delete existing استحواذات
        deleteEsthawa3at();
        break;
    default:
        http_response_code(405);
        echo json_encode(array('error' => 'Method not allowed'));
        exit;
}

// Function to get all استحواذات
function getEsthawa3at() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM استحواذات');
    $stmt->execute();
    $esthawa3at = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($esthawa3at);
}

// Function to create new استحواذات
function createEsthawa3at() {
    global $pdo;
    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }
    
    // Sanitize input data
    $name = htmlspecialchars($inputData['name']);
    $description = htmlspecialchars($inputData['description']);
    
    // Insert new استحواذات into database
    $stmt = $pdo->prepare('INSERT INTO استحواذات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    // Return created استحواذات
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Esthawa3at created successfully'));
}

// Function to update existing استحواذات
function updateEsthawa3at() {
    global $pdo;
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }
    
    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }
    
    // Sanitize input data
    $id = htmlspecialchars($inputData['id']);
    $name = htmlspecialchars($inputData['name']);
    $description = htmlspecialchars($inputData['description']);
    
    // Update existing استحواذات in database
    $stmt = $pdo->prepare('UPDATE استحواذات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    // Return updated استحواذات
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Esthawa3at updated successfully'));
}

// Function to delete existing استحواذات
function deleteEsthawa3at() {
    global $pdo;
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }
    
    // Validate input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }
    
    // Sanitize input data
    $id = htmlspecialchars($inputData['id']);
    
    // Delete existing استحواذات from database
    $stmt = $pdo->prepare('DELETE FROM استحواذات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // Return deleted استحواذات
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Esthawa3at deleted successfully'));
}