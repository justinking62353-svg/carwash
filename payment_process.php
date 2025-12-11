<?php
require 'db_connect.php';

$name = $_POST['name'];
$card = $_POST['card'];
$amount = $_POST['amount'];
$service = $_POST['service'];

// Dummy transaction ID (random)
$txnid = "TXN" . rand(100000, 999999);

$sql = "INSERT INTO payments (name, card_no, amount, service, txnid)
        VALUES ('$name', '$card', '$amount', '$service', '$txnid')";

if ($conn->query($sql) === TRUE) {
    echo "
    <h2>Payment Successful ✔</h2>
    <p>Thank you, <b>$name</b></p>
    <p>Service: <b>$service</b></p>
    <p>Amount Paid: <b>₹$amount</b></p>
    <p>Transaction ID: <b>$txnid</b></p>
    <br>
    <a href='payment.html'>Go Back</a>
    ";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
