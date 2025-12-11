document.getElementById('loginForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const errorMessage = document.getElementById('errorMessage');

    errorMessage.textContent = '';
    errorMessage.classList.remove('show');
    
    const loginButton = document.querySelector('.login-button');
    loginButton.innerHTML = 'Logging in...';
    loginButton.disabled = true;

    // AJAX Call to PHP Backend
    fetch('login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ username, password })
    })
    .then(response => response.json())
    .then(data => {
        loginButton.innerHTML = 'LOGIN <span class="icon">➡️</span>';
        loginButton.disabled = false;

        if (data.success) {
            errorMessage.textContent = 'Login successful! Redirecting...';
            errorMessage.style.color = '#4CAF50';
            errorMessage.classList.add('show');
            
            setTimeout(() => {
                window.location.href = 'dashboard.php';
            }, 1000);

        } else {
            errorMessage.textContent = data.message || 'Invalid username or password.';
            errorMessage.style.color = '#ff6b6b';
            errorMessage.classList.add('show');
            
            const loginBox = document.querySelector('.login-box');
            loginBox.style.animation = 'shake 0.5s';
            setTimeout(() => { loginBox.style.animation = ''; }, 500);
        }
    })
    .catch(error => {
        loginButton.innerHTML = 'LOGIN <span class="icon">➡️</span>';
        loginButton.disabled = false;
        console.error('Fetch error:', error);
        errorMessage.textContent = 'A network error occurred. Please try again.';
        errorMessage.style.color = '#ff6b6b';
        errorMessage.classList.add('show');
    });
});