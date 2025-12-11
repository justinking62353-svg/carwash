<?php
header('Content-Type: application/json');
// Include the database connection details from your login/register files
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');  // *** IMPORTANT: Use your corrected credentials here ***
define('DB_PASSWORD', '');      // *** IMPORTANT: Use your corrected credentials here ***
define('DB_NAME', 'carwash_db');

// Establish Connection
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    // Log the error for internal debugging
    error_log("Database Connection Error in Predictive Data: " . $conn->connect_error);
    echo json_encode(['success' => false, 'message' => 'System offline. Cannot fetch real-time data.']);
    exit;
}

// SQL Query to get the latest data for all equipment
// Joins equipment details with the latest sensor data reading
$sql = "
SELECT
    e.equipment_id,
    e.bay_number,
    e.component_name,
    e.max_cycles,
    e.current_status,
    sd.current_cycles,
    sd.wear_level,
    sd.risk_score
FROM 
    equipment e
JOIN 
    sensor_data sd ON e.equipment_id = sd.equipment_id
WHERE 
    sd.timestamp = (
        SELECT MAX(timestamp) 
        FROM sensor_data 
        WHERE equipment_id = e.equipment_id
    )
ORDER BY 
    sd.wear_level DESC;
";

$result = $conn->query($sql);
$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $data]);
} else {
    echo json_encode(['success' => false, 'message' => 'No sensor data available.']);
}

$conn->close();
?>