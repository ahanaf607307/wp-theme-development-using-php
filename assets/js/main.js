/**
 * Ahanaf Theme Pro Main JS Script
 */

document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alert banners after 6 seconds
    const alerts = document.querySelectorAll('.alert-success');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        }, 6000);
    });

    // Password confirmation validation check
    const registerForm = document.querySelector('form[action*="register"]');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password');
            const confirmPw = document.getElementById('confirm_password');
            
            if (password && confirmPw && password.value !== confirmPw.value) {
                e.preventDefault();
                alert('Passwords do not match. Please double-check your password fields.');
            }
        });
    }
});
