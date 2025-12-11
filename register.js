// Function to check password strength (same as before)
function checkPasswordStrength(password) {
    let score = 0;
    if (!password || password.length < 8) return 0; // Enforce minimum length 8
    
    // Constraints: Uppercase, Lowercase, Numbers, Special Chars
    if (/[A-Z]/.test(password)) { score += 25; }
    if (/[a-z]/.test(password)) { score += 25; }
    if (/\d/.test(password)) { score += 25; }
    if (/[^A-Za-z0-9]/.test(password)) { score += 25; }
    
    return score;
}

// Function to update the visual strength meter (same as before)
function updateStrengthMeter(score) {
    const bar = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');
    
    let color = '#ff6b6b';
    let strength = 'Low Strength (Min 8 chars)';

    if (score < 50) {
        bar.style.width = '33%';
        color = '#ff6b6b';
        strength = 'Low Strength';
    } else if (score < 100) {
        bar.style.width = '66%';
        color = '#ffc312';
        strength = 'Medium Strength';
    } else if (score === 100) {
        bar.style.width = '100%';
        color = '#4CAF50';
        strength = 'High Strength';
    } else {
         bar.style.width = '10%'; // For scores less than 25/8 chars
         color = '#ff6b6b';
    }

    bar.style.backgroundColor = color;
    text.textContent = `Password Strength: ${strength}`;
    text.style.color = color;
}

// Real-time password checking
document.getElementById('regPassword').addEventListener('input', function() {
    const password = this.value;
    const score = checkPasswordStrength(password);
    updateStrengthMeter(score);
});


// Form Submission Handler
document.getElementById('registerForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const username = document.getElementById('regUsername').value;
    const password = document.getElementById('regPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const regMessage = document.getElementById('regMessage');
    const score = checkPasswordStrength(password);

    regMessage.textContent = '';
    regMessage.classList.remove('show');
    
    // 1. Check if passwords match
    if (password !== confirmPassword) {
        regMessage.textContent = 'Error: Passwords do not match.';
        regMessage.style.color = '#ff6b6b';
        regMessage.classList.add('show');
        return;
    }
    
    // 2. Enforce Minimum Strength (Must be Medium or High, score >= 50)
    if (score < 50) {
        regMessage.textContent = 'Error: Password strength is too low. Must include 8+ chars and various types (Upper/Lower/Number).';
        regMessage.style.color = '#ff6b6b';
        regMessage.classList.add('show');
        return;
    }

    const registerButton = document.querySelector('.login-button');
    registerButton.innerHTML = 'Registering...';
    registerButton.disabled = true;

    // Send data to PHP backend
    fetch('register_user.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ username, password })
    })
    .then(response => response.json())
    .then(data => {
        registerButton.innerHTML = 'REGISTER <span class="icon">✅</span>';
        registerButton.disabled = false;

        if (data.success) {
            regMessage.textContent = 'Registration successful! Redirecting to login...';
            regMessage.style.color = '#4CAF50';
            regMessage.classList.add('show');
            
            setTimeout(() => {
                window.location.href = 'index.html';
            }, 1500);

        } else {
            regMessage.textContent = data.message || 'Registration failed. Please try again.';
            regMessage.style.color = '#ff6b6b';
            regMessage.classList.add('show');
        }
    })
    .catch(error => {
        registerButton.innerHTML = 'REGISTER <span class="icon">✅</span>';
        registerButton.disabled = false;
        console.error('Fetch error:', error);
        regMessage.textContent = 'A network error occurred. Please try again.';
        regMessage.style.color = '#ff6b6b';
        regMessage.classList.add('show');
    });
});