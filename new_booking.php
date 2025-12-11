<!DOCTYPE html>
<html>
<head>
    <title>New Booking</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="form-container">
    <h2>New Booking</h2>

    <form action="save_booking.php" method="POST">
        
        <label>Customer Name</label>
        <input type="text" name="customer_name" required>

        <label>Vehicle Number</label>
        <input type="text" name="vehicle_number" required>

        <label>Service Type</label>
        <select name="service_type">
            <option>Basic Wash</option>
            <option>Premium Wash</option>
            <option>Interior Cleaning</option>
            <option>Full Detailing</option>
        </select>

        <label>Booking Date</label>
        <input type="date" name="date" required>

        <label>Booking Time</label>
        <input type="time" name="time" required>

        <label>Amount (₹)</label>
        <input type="number" name="amount" required>

        <button type="submit">Save Booking</button>
    </form>
</div>
</body>
</html>
