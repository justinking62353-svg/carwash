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
    <title>CWMS Dashboard - Next Gen</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="dashboard.css"> </head>
<body>
    <div class="background-animation"></div>

    <div class="dashboard-wrapper">
        
        <aside class="sidebar">
            <h1 class="logo">CWMS <span>X</span></h1>
           <nav class="main-nav">
                <a href="dashboard.php" class="nav-item active">Dashboard</a>
                <a href="appointments.php" class="nav-item">Appointments</a>
                <a href="fleet_analytics.php" class="nav-item">Fleet Analytics (Predictive)</a>
                <a href="personnel_hub.php" class="nav-item">Personnel Hub (Sentiment)</a>
                <a href="payment.html" class="nav-item">Payments</a></li>
            </nav>
            <form action="logout.php" method="POST">
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </aside>

        <main class="main-content">
            <header class="dashboard-header">
                <h2>Welcome back, <?php echo $username; ?>!</h2>
                <div class="header-actions">
                  <div class="top-buttons">
    <a href="new_booking.php" class="btn">New Booking</a>
    <a href="dailyreport.php" class="btn">Daily Report</a>
        </div>

                </div>
            </header>

            <section class="card-grid">
                
                <div class="dashboard-card status-card predictive-maint-card">
                    <h3 class="card-title">🔮 Predictive Maintenance</h3>
                    <div class="card-content">
                        <p class="status-indicator low-risk">System Health: **Optimal**</p>
                        <p>Next required equipment service: **Bay 3 Water Filter** (7 days)</p>
                        <button class="crazy-button fix-now">Schedule Filter Change</button>
                    </div>
                </div>

                <div class="dashboard-card status-card dynamic-pricing-card">
                    <h3 class="card-title">📈 Dynamic Pricing Engine</h3>
                    <div class="card-content">
                        <p>Current Traffic Index: **High**</p>
                        <p>Suggested **Price Adjustment**: **+5%** on Premium Wash.</p>
                        <div class="price-controls">
                            <button class="crazy-button price-btn apply-price-btn">Apply +5% (Live)</button>
                            <button class="crazy-button price-btn">Override</button>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card large-card sentiment-card">
                    <h3 class="card-title">😊 Customer Sentiment Score</h3>
                    <div class="card-content">
                        <div class="sentiment-gauge">
                            <span class="score">9.1</span> / 10
                            <p class="sentiment-summary">Recent comments trend: **Positive** (focus: speed).</p>
                        </div>
                        <p class="detail">2 negative reviews detected in the last hour.</p>
                        <button class="crazy-button check-reviews">Investigate</button>
                    </div>
                </div>
                
                <div class="dashboard-card metric-card">
                    <h3 class="card-title">Total Washes Today</h3>
                    <p class="metric-value">47</p>
                </div>

            </section>
        </main>
    </div>
    <script src="dashboard.js"></script>
</body>
</html>
</body>
</html>