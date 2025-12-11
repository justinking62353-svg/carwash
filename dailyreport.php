<!DOCTYPE html>
<html>
<head>
    <title>Daily Report</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<h2 style="text-align:center;color:white;">Daily Report</h2>

<?php
require_once('includes/connect.php'); 
$today = date("Y-m-d");
$sql = "SELECT * FROM bookings WHERE date='$today'";
$result = $conn->query($sql);
?>

<table class="report-table">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Vehicle</th>
        <th>Service</th>
        <th>Time</th>
        <th>Amount</th>
    </tr>

<?php
$sum = 0;

while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['customer_name']."</td>
            <td>".$row['vehicle_number']."</td>
            <td>".$row['service_type']."</td>
            <td>".$row['time']."</td>
            <td>₹".$row['amount']."</td>
        </tr>";

    $sum += $row['amount'];
}
?>

</table>

<h3 style="text-align:center;color:white;">Total Revenue Today: ₹<?php echo $sum; ?></h3>

</body>
</html>
