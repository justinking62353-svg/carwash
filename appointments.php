<?php
// Include security check from dashboard.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.html');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CWMS - Appointments</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="background-animation"></div>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <h1 class="logo">CWMS <span>X</span></h1>
            <nav class="main-nav">
                <a href="dashboard.php" class="nav-item">Dashboard</a>
                <a href="appointments.php" class="nav-item active">Appointments</a>
                <a href="fleet_analytics.php" class="nav-item">Fleet Analytics (Predictive)</a>
                <a href="personnel_hub.php" class="nav-item">Personnel Hub (Sentiment)</a>
                <a href="payment.html" class="nav-item">Payments</a></li>
            </nav>
            <form action="logout.php" method="POST"><button type="submit" class="logout-button">Logout</button></form>
        </aside>

        <main class="main-content">
            <header class="dashboard-header">
                <h2>📅 Current Appointments</h2>
                <div class="header-actions">
                    <button class="cool-button primary-btn">Add New Booking</button>
                </div>
            </header>

            <div class="dashboard-card" style="grid-column: span 3; padding: 30px;">
                <h3 class="card-title">Today's Schedule</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Customer Name</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>9:00 AM</td><td>John Doe</td><td>Premium Wash</td><td>**In Progress**</td><td><button class="crazy-button fix-now" style="margin-top:0;">Complete</button></td></tr>
                        <tr><td>10:30 AM</td><td>Jane Smith</td><td>Standard Wash</td><td>**Pending**</td><td><button class="cool-button" style="margin-top:0;">Start</button></td></tr>
                        </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>