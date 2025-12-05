// ======================================
// Central JS for Car Showroom LMS Project
// ======================================

// Display alert messages if any
function showAlert(message, type='info') {
    // type: 'success', 'error', 'info'
    let alertBox = document.createElement('div');
    alertBox.className = `custom-alert ${type}`;
    alertBox.innerText = message;

    document.body.appendChild(alertBox);

    setTimeout(() => {
        alertBox.remove();
    }, 3000); // disappears after 3 seconds
}

// ======================================
// Form Validations
// ======================================

// Login form validation
function validateLogin() {
    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value.trim();

    if(email === '' || password === '') {
        showAlert('All fields are required', 'error');
        return false;
    }
    return true;
}

// Signup form validation
function validateSignup() {
    let name = document.getElementById('name').value.trim();
    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value.trim();
    let phone = document.getElementById('phone').value.trim();

    if(name === '' || email === '' || password === '' || phone === '') {
        showAlert('All fields are required', 'error');
        return false;
    }
    return true;
}

// Contact form validation
function validateContact() {
    let name = document.getElementById('name').value.trim();
    let email = document.getElementById('email').value.trim();
    let message = document.getElementById('message').value.trim();

    if(name === '' || email === '' || message === '') {
        showAlert('All fields are required', 'error');
        return false;
    }
    return true;
}

// Feedback form validation
function validateFeedback() {
    let message = document.getElementById('message').value.trim();
    if(message === '') {
        showAlert('Please write a feedback message', 'error');
        return false;
    }
    return true;
}

// ======================================
// Smooth scroll for anchor links (optional)
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// ======================================
// Example: Trigger alert on successful order
// Can be called from PHP echo
// showAlert('Order placed successfully!', 'success');
