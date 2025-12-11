<?php
header('Content-Type: application/json');

// 1. Database Connection Details - IMPORTANT: UPDATE THESE
// ...
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');   // <--- CHANGE MADE HERE
define('DB_PASSWORD', '');       // <--- CHANGE MADE HERE (Empty quotes for no password)
define('DB_NAME', 'carwash_db'); 
// ...       

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// 2. Establish Connection and Check Error
try {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again later.']);
    exit;
}

// 3. Get Data and Sanitize
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

// Basic sanitization and validation
$username = trim($username); // Use trim before htmlspecialchars for better consistency
$password = trim($password);

if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in both fields.']);
    $conn->close();
    exit;
}

// Further input validation (e.g., minimum length for username)
if (strlen($username) < 3) {
    echo json_encode(['success' => false, 'message' => 'Username must be at least 3 characters long.']);
    $conn->close();
    exit;
}
// Note: Password length/strength checked on the front-end (register.js)

// 4. Check for existing username (using the same logic, but wrapped in a check for preparation failure)
$check_sql = "SELECT id FROM users WHERE username = ?";
$check_stmt = $conn->prepare($check_sql);

if (!$check_stmt) {
    error_log("Register Check Query Preparation Failed: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'An internal error occurred during username check.']);
    $conn->close();
    exit;
}

$check_stmt->bind_param("s", $username);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Username already exists. Please choose another.']);
    $check_stmt->close();
    $conn->close();
    exit;
}
$check_stmt->close();

// 5. Secure Password Hashing
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 6. Insert new user
$insert_sql = "INSERT INTO users (username, password) VALUES (?, ?)";
$insert_stmt = $conn->prepare($insert_sql);

if (!$insert_stmt) {
    error_log("Register Insert Query Preparation Failed: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'An internal error occurred during user insertion.']);
    $conn->close();
    exit;
}

$insert_stmt->bind_param("ss", $username, $hashed_password);

if ($insert_stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User registered successfully.']);
} else {
    // Log actual DB error but send generic message to user
    error_log("User Insertion Failed: " . $insert_stmt->error);
    echo json_encode(['success' => false, 'message' => 'Registration failed due to a server error.']);
}

// 7. Clean up
$insert_stmt->close();
$conn->close();
?>