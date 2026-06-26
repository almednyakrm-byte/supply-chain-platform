<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define database table name
$tableName = 'توريدات';

// Define allowed columns for CRUD operations
$allowedColumns = array('id', 'name', 'description', 'price', 'quantity');

// Define validation rules
$validationRules = array(
    'name' => 'required',
    'description' => 'required',
    'price' => 'required|numeric',
    'quantity' => 'required|numeric'
);

// Validate input data
foreach ($validationRules as $field => $rules) {
    if (isset($input[$field])) {
        $input[$field] = trim($input[$field]);
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input: ' . $field . ' is required'));
            exit;
        }
    }
}

// Sanitize input data
foreach ($input as $field => $value) {
    if (in_array($field, $allowedColumns)) {
        $input[$field] = filter_var($value, FILTER_SANITIZE_STRING);
    }
}

// Handle CRUD operations
if (isset($_GET['id'])) {
    // GET operation
    $stmt = $pdo->prepare("SELECT * FROM $tableName WHERE id = :id");
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $result = $stmt->fetch();
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
} elseif (isset($_POST['id']) && $_SESSION['user_role'] == 'admin') {
    // PUT operation
    $stmt = $pdo->prepare("UPDATE $tableName SET name = :name, description = :description, price = :price, quantity = :quantity WHERE id = :id");
    $stmt->bindParam(':id', $_POST['id']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->bindParam(':price', $input['price']);
    $stmt->bindParam(':quantity', $input['quantity']);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_POST['id']) && $_SESSION['user_role'] == 'admin') {
    // DELETE operation
    $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
    $stmt->bindParam(':id', $_POST['id']);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} else {
    // POST operation
    $stmt = $pdo->prepare("INSERT INTO $tableName (name, description, price, quantity) VALUES (:name, :description, :price, :quantity)");
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->bindParam(':price', $input['price']);
    $stmt->bindParam(':quantity', $input['quantity']);
    if ($stmt->execute()) {
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

?>