<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Check if input is valid
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

// Check if user is admin for edit/deletion
if (isset($input['action']) && in_array($input['action'], ['edit', 'delete'])) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Handle CRUD operations
if (isset($input['action'])) {
    switch ($input['action']) {
        case 'get':
            // Get all materials
            $stmt = $pdo->prepare('SELECT * FROM materials');
            $stmt->execute();
            $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($materials);
            break;
        case 'getById':
            // Get material by ID
            $stmt = $pdo->prepare('SELECT * FROM materials WHERE id = :id');
            $stmt->bindParam(':id', $input['id']);
            $stmt->execute();
            $material = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$material) {
                http_response_code(404);
                echo json_encode(['error' => 'Material not found']);
            } else {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode($material);
            }
            break;
        case 'create':
            // Create new material
            $name = trim($input['name']);
            $description = trim($input['description']);
            if (empty($name) || empty($description)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid input']);
                exit;
            }
            $stmt = $pdo->prepare('INSERT INTO materials (name, description) VALUES (:name, :description)');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->execute();
            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Material created successfully']);
            break;
        case 'edit':
            // Edit existing material
            $id = $input['id'];
            $name = trim($input['name']);
            $description = trim($input['description']);
            if (empty($name) || empty($description)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid input']);
                exit;
            }
            $stmt = $pdo->prepare('UPDATE materials SET name = :name, description = :description WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->execute();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Material updated successfully']);
            break;
        case 'delete':
            // Delete material
            $id = $input['id'];
            $stmt = $pdo->prepare('DELETE FROM materials WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Material deleted successfully']);
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
}