<?php
session_start();

// Helper functions
function getRequestData() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_POST)) {
            return $_POST;
        } else {
            return json_decode(file_get_contents('php://input'), true);
        }
    }
    return [];
}

function sendResponse($success, $message, $data = null, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function loadUsers() {
    $filePath = __DIR__ . '/users.json';
    if (!file_exists($filePath)) {
        return [];
    }
    $data = file_get_contents($filePath);
    return json_decode($data, true) ?: [];
}

function saveUsers($users) {
    $filePath = __DIR__ . '/users.json';
    return file_put_contents($filePath, json_encode($users, JSON_PRETTY_PRINT)) !== false;
}

function findUserByEmail($email) {
    $users = loadUsers();
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            return $user;
        }
    }
    return null;
}

function emailExists($email) {
    return findUserByEmail($email) !== null;
}

// Main API logic
$data = getRequestData();
$action = $data['action'] ?? '';

switch ($action) {
    case 'register':
        handleRegister($data);
        break;
    case 'login':
        handleLogin($data);
        break;
    case 'logout':
        handleLogout();
        break;
    case 'user':
        handleUser();
        break;
    default:
        sendResponse(false, 'Invalid action', null, 400);
}

function handleRegister($data) {
    $nickname = isset($data['nickname']) ? sanitizeInput($data['nickname']) : '';
    $email = isset($data['email']) ? sanitizeInput($data['email']) : '';
    $password = $data['password'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';

    if (empty($nickname)) {
        sendResponse(false, 'Nickname is required', null, 400);
    }

    if (strlen($nickname) < 3) {
        sendResponse(false, 'Nickname must be at least 3 characters long', null, 400);
    }

    if (empty($email)) {
        sendResponse(false, 'Email is required', null, 400);
    }

    if (!validateEmail($email)) {
        sendResponse(false, 'Invalid email format', null, 400);
    }

    if (emailExists($email)) {
        sendResponse(false, 'Email already registered', null, 400);
    }

    if (empty($password)) {
        sendResponse(false, 'Password is required', null, 400);
    }

    if (strlen($password) < 6) {
        sendResponse(false, 'Password must be at least 6 characters long', null, 400);
    }

    if ($password !== $confirmPassword) {
        sendResponse(false, 'Passwords do not match', null, 400);
    }

    $users = loadUsers();

    $newUser = [
        'id' => uniqid('user_', true),
        'nickname' => $nickname,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s')
    ];

    $users[] = $newUser;

    if (saveUsers($users)) {
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $newUser['id'];
        $_SESSION['user_email'] = $newUser['email'];
        $_SESSION['user_nickname'] = $newUser['nickname'];
        
        sendResponse(true, 'Registration successful', [
            'id' => $newUser['id'],
            'nickname' => $newUser['nickname'],
            'email' => $newUser['email'],
            'created_at' => $newUser['created_at']
        ], 201);
    } else {
        sendResponse(false, 'Failed to save user data', null, 500);
    }
}

function handleLogin($data) {
    $email = isset($data['email']) ? sanitizeInput($data['email']) : '';
    $password = $data['password'] ?? '';

    if (empty($email)) {
        sendResponse(false, 'Email is required', null, 400);
    }

    if (empty($password)) {
        sendResponse(false, 'Password is required', null, 400);
    }

    $user = findUserByEmail($email);

    if (!$user) {
        sendResponse(false, 'Invalid email or password', null, 401);
    }

    if (!password_verify($password, $user['password'])) {
        sendResponse(false, 'Invalid email or password', null, 401);
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_nickname'] = $user['nickname'];

    sendResponse(true, 'Login successful', [
        'id' => $user['id'],
        'nickname' => $user['nickname'],
        'email' => $user['email'],
        'created_at' => $user['created_at']
    ], 200);
}

function handleLogout() {
    session_unset();
    session_destroy();
    sendResponse(true, 'Logout successful', null, 200);
}

function handleUser() {
    if (!isset($_SESSION['user_id'])) {
        sendResponse(false, 'Not authenticated', null, 401);
    }

    sendResponse(true, 'User data retrieved', [
        'id' => $_SESSION['user_id'],
        'nickname' => $_SESSION['user_nickname'],
        'email' => $_SESSION['user_email']
    ], 200);
}