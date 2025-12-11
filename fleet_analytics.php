<?php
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
    <title>CWMS - Fleet Analytics</title>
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
                <a href="appointments.php" class="nav-item">Appointments</a>
                <a href="fleet_analytics.php" class="nav-item active">Fleet Analytics (Predictive)</a>
                <a href="personnel_hub.php" class="nav-item">Personnel Hub (Sentiment)</a>
                 <a href="payment.html" class="nav-item">Payments</a></li>
            </nav>
            <form action="logout.php" method="POST">
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </aside>
        <main class="main-content">
            <header class="dashboard-header">
                <h2>⚙️ Predictive Maintenance Hub</h2>
                <div class="header-actions">
                    <button class="cool-button primary-btn">View Maintenance History</button>
                </div>
            </header>

            <section class="card-grid" style="grid-template-columns: repeat(2, 1fr);">
                
                <div class="dashboard-card predictive-maint-card">
                    <h3 class="card-title">Bay 3 - Water Filter Health</h3>
                    <div class="card-content">
                        <p>Usage Cycles: **1250** (Max 1300)</p>
                        <p class="status-indicator">Predicted Failure: **7 days**</p>
                        <div style="height: 100px; background: repeating-linear-gradient(90deg, #4CAF50, #4CAF50 80%, #ff6b6b 95%, #ff6b6b 100%); border-radius: 5px;"></div>
                        <p style="font-size: 12px; margin-top: 5px;">Wear Level: 92%</p>
                        <button class="crazy-button fix-now">Schedule Service Now</button>
                    </div>
                </div>

                <div class="dashboard-card dynamic-pricing-card">
                    <h3 class="card-title">Bay 1 - Main Brush Motor Torque</h3>
                    <div class="card-content">
                        <p>Average Torque Deviation: **-1.2%**</p>
                        <p class="status-indicator low-risk">Status: **Stable**</p>
                        <p>No immediate maintenance needed. System operating within **98% efficiency**.</p>
                        <button class="crazy-button price-btn">Run Diagnostics</button>
                    </div>
                </div>
                
                <div class="dashboard-card">


                    <h3 class="card-title">Spare Parts Inventory Alert</h3>
                    <div class="card-content">
                        <p style="color: #ff6b6b; font-weight: bold;">Alert: Water Filter (Model X-5) Stock: 1</p>
                        <p>Recommended Minimum Stock: 3</p>
                        <button class="crazy-button apply-price-btn" style="background: #e55a5a;">Auto-Reorder (Urgent)</button>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <script>
        // JS needed to dynamically fetch real-time sensor data here
    </script>

</body>
</html>