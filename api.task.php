<?php
include('config/config.php');

// Get request method and data
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

// route requests based on action
if ($method === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action']; //read
} elseif ($method === 'POST' && isset($input['action'])) {
    $action = $input['action']; //create || update || delete
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

// Handle different CRUD operations
switch($action) {
    case 'create':
        createTask($pdo, $input);
        break;
    case 'read':
        readTasks($pdo);
        break;
    case 'update':
        updateTask($pdo, $input);
        break;
    case 'delete':
        deleteTask($pdo, $input);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function createTask($pdo, $data) {
    try {
        if (empty($data['title']) || empty($data['description'])) {
            echo json_encode(['success' => false, 'message' => 'Title and description are required']);
            return;
        }
        
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description) VALUES (?, ?)");
        $stmt->execute([$data['title'], $data['description']]);
        
        echo json_encode(['success' => true, 'message' => 'Task created successfully', 'id' => $pdo->lastInsertId()]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to create task: ' . $e->getMessage()]);
    }
}

function readTasks($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'tasks' => $tasks]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to read tasks: ' . $e->getMessage()]);
    }
}

function updateTask($pdo, $data) {
    try {
        if (empty($data['id']) || empty($data['title']) || empty($data['description'])) {
            echo json_encode(['success' => false, 'message' => 'ID, title, and description are required']);
            return;
        }
        
        $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ? WHERE id = ?");
        $stmt->execute([$data['title'], $data['description'], $data['id']]);
        
        echo json_encode(['success' => true, 'message' => 'Task updated successfully']);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to update task: ' . $e->getMessage()]);
    }
}

function deleteTask($pdo, $data) {
    try {
        if (empty($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'Task ID is required']);
            return;
        }
        
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$data['id']]);
        
        echo json_encode(['success' => true, 'message' => 'Task deleted successfully']);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to delete task: ' . $e->getMessage()]);
    }
}
