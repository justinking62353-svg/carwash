<?php
header('Content-Type: application/json');
session_start();

// 1. Database Connection Details - IMPORTANT: UPDATE THESE
// In login.php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');   // MUST be 'root'
define('DB_PASSWORD', '');       // MUST be '' (empty string)
define('DB_NAME', 'carwash_db');         

// Set error reporting for development (you might turn this off in production)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// 2. Establish Connection and Check Error
try {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    $conn->set_charset("utf8mb4"); // Ensure character set consistency
} catch (Exception $e) {
    // Log the actual error but send a generic message to the user
    error_log("Database Connection Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again later.']);
    exit;
}

// 3. Get Data and Prepare
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in both fields.']);
    exit;
}

// 4. Query Database securely
$sql = "SELECT id, username, password FROM users WHERE username = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("Login Query Preparation Failed: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'An internal error occurred.']);
    $conn->close();
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $hashed_password = $user['password'];

    // 5. Verify password against the hash
    if (password_verify($password, $hashed_password)) {
        // SUCCESS: Start session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        // Regenerate session ID to prevent Session Fixation attacks
        session_regenerate_id(true); 

        echo json_encode(['success' => true, 'message' => 'Login successful.']);
    } else {
        // FAILURE: Password mismatch (Use generic message for security)
        echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
    }
} else {
    // FAILURE: User not found (Use generic message for security)
    echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
}

// 6. Clean up
$stmt->close();
$conn->close();
?>