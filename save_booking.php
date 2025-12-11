<?php
include 'db_connect.php';

$customer_name = $_POST['customer_name'];
$vehicle_number = $_POST['vehicle_number'];
$service_type   = $_POST['service_type'];
$date           = $_POST['date'];
$time           = $_POST['time'];
$amount         = $_POST['amount'];

$sql = "INSERT INTO bookings (customer_name, vehicle_number, service_type, date, time, amount)
        VALUES ('$customer_name', '$vehicle_number', '$service_type', '$date', '$time', '$amount')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Booking Added Successfully!'); window.location='dashboard.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
