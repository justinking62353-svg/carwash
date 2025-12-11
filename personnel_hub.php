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
    <title>CWMS - Personnel Hub</title>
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
                <a href="fleet_analytics.php" class="nav-item">Fleet Analytics (Predictive)</a>
                <a href="personnel_hub.php" class="nav-item active">Personnel Hub (Sentiment)</a>
                 <a href="payment.html" class="nav-item">Payments</a></li>
            </nav>
            <form action="logout.php" method="POST">
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </aside>
        <main class="main-content">
            <header class="dashboard-header">
                <h2>💬 Sentiment & Pricing Control</h2>
                <div class="header-actions">
                    <button class="cool-button primary-btn">Staff Rota</button>
                </div>
            </header>

            <section class="card-grid" style="grid-template-columns: 2fr 1fr;">

                <div class="dashboard-card sentiment-card">
                    <h3 class="card-title">Live Customer Feedback Stream</h3>
                    <div style="max-height: 300px; overflow-y: scroll; padding-right: 15px;">
                        <p style="font-style: italic; color: #4CAF50;">[17:01] "The service was super fast today!" (POSITIVE)</p>
                        <p style="font-style: italic; color: #ff6b6b;">[16:55] "Still waiting 20 minutes for the tire treatment." (NEGATIVE - Speed)</p>
                        <p style="font-style: italic; color: #FFD700;">[16:40] "Good job, but I wish the vacuum area was tidier." (NEUTRAL - Environment)</p>
                        <p style="font-style: italic; color: #4CAF50;">[16:35] "Great shine, thanks to Bay 2 team!" (POSITIVE - Quality)</p>
                        </div>
                    <button class="crazy-button check-reviews">Generate Sentiment Report</button>
                </div>

                <div class="dashboard-card dynamic-pricing-card">
                    <h3 class="card-title">Dynamic Price Adjustment</h3>
                    <p style="font-size: 14px;">Traffic: **High (85% Capacity)**</p>
                    <p style="font-size: 14px;">Weather: **Sunny (High Demand)**</p>
                    
                    <div class="card-content" style="margin-top: 15px;">
                        <p style="font-weight: bold; color: #FFD700;">Current Price Modifier: **+5%**</p>
                        <p style="font-size: 12px;">(Applied automatically at 16:30)</p>
                        <select style="width: 100%; padding: 10px; margin: 15px 0;">
                            <option value="default">Default Pricing (0%)</option>
                            <option value="plus5" selected>High Demand (+5%)</option>
                            <option value="plus10">Peak Rush (+10%)</option>
                            <option value="minus5">Low Traffic (-5%)</option>
                        </select>
                        <button class="crazy-button apply-price-btn" style="width: 100%;">APPLY MANUAL OVERRIDE</button>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <script>
        // JS needed to dynamically load real-time sentiment data and apply pricing changes
    </script>
</body>
</html>