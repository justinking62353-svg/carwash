document.addEventListener('DOMContentLoaded', () => {
    // 1. Function to Fetch Predictive Maintenance Data
    const fetchPredictiveData = async () => {
        try {
            const response = await fetch('fetch_predictive_data.php');
            const result = await response.json();

            if (result.success && result.data.length > 0) {
                updatePredictiveCard(result.data);
            } else {
                // Handle case where no data is returned
                updateErrorCard('Predictive Maintenance', 'No sensor data found.');
            }
        } catch (error) {
            console.error('Error fetching predictive data:', error);
            updateErrorCard('Predictive Maintenance', 'Failed to connect to sensor API.');
        }
    };

    // 2. Function to Update the Dashboard Card with Fetched Data
    const updatePredictiveCard = (data) => {
        // Find the component with the highest risk (highest wear_level)
        const highestRiskComponent = data.sort((a, b) => b.wear_level - a.wear_level)[0];
        
        // Calculate days remaining (Simple linear calculation based on max_cycles vs current_cycles)
        const cyclesRemaining = highestRiskComponent.max_cycles - highestRiskComponent.current_cycles;
        // Assuming 100 cycles per day on average for a rough estimate
        const daysRemaining = Math.max(1, Math.floor(cyclesRemaining / 100)); 

        const card = document.querySelector('.predictive-maint-card');
        
        // Determine system health based on the highest risk score
        let systemHealth = 'Optimal';
        let healthClass = 'low-risk';
        let actionText = 'Schedule Filter Change';

        if (highestRiskComponent.risk_score >= 80) {
            systemHealth = 'Critical';
            healthClass = 'critical-risk'; // We need to add this class to dashboard.css
            actionText = 'URGENT Service Required';
        } else if (highestRiskComponent.risk_score >= 50) {
            systemHealth = 'Warning';
            healthClass = 'warning-risk'; // We need to add this class to dashboard.css
        }

        // Update the card HTML content
        card.querySelector('.status-indicator').textContent = `System Health: **${systemHealth}**`;
        card.querySelector('.status-indicator').className = `status-indicator ${healthClass}`;
        
        card.querySelector('.card-content p:nth-child(2)').innerHTML = 
            `Next required service: **Bay ${highestRiskComponent.bay_number} ${highestRiskComponent.component_name}** (${daysRemaining} days)`;
        
        card.querySelector('.crazy-button.fix-now').textContent = actionText;
    };

    // 3. Simple Error/Fallback Update Function
    const updateErrorCard = (cardTitle, message) => {
        const card = Array.from(document.querySelectorAll('.dashboard-card h3')).find(h3 => h3.textContent.includes(cardTitle)).closest('.dashboard-card');
        if (card) {
            card.querySelector('.card-content').innerHTML = 
                `<p style="color: #ff6b6b; font-weight: bold;">Error: ${message}</p>`;
        }
    }

    // Initialize fetching data when the dashboard loads
    fetchPredictiveData(); 
    
    // Refresh data every 60 seconds (Simulating real-time updates)
    setInterval(fetchPredictiveData, 60000); 
});