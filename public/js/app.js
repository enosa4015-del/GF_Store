// Sweet Store - Main JavaScript

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});

// Toggle password visibility
function togglePassword(btn) {
    var input = btn.parentElement.querySelector('input');
    var icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Add to cart via AJAX
document.querySelectorAll('.add-to-cart').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        var productId = this.dataset.productId;
        var token = document.querySelector('meta[name="csrf-token"]').content;
        fetch('/cart/add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        }).then(function(r) {
            if (r.redirected) { window.location.href = '/login'; return; }
            return r.json();
        }).then(function(data) {
            if (data && data.success) {
                var badge = document.getElementById('cartCount');
                if (badge) badge.textContent = data.cart_count;
                Swal.fire({ icon: 'success', title: 'تم!', text: data.message, timer: 1500, showConfirmButton: false });
            }
        }).catch(function() {
            window.location.href = '/login';
        });
    });
});

// Cart Add Buttons
document.querySelectorAll('.add-to-cart-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        var form = this.closest('form');
        var formData = new FormData(form);
        var token = document.querySelector('meta[name="csrf-token"]').content;
        fetch('/cart/add', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
            body: formData
        }).then(function(r) {
            if (r.redirected) { window.location.href = '/login'; return; }
            return r.json();
        }).then(function(data) {
            if (data && data.success) {
                var badge = document.getElementById('cartCount');
                if (badge) badge.textContent = data.cart_count;
                Swal.fire({ icon: 'success', title: 'تم!', text: data.message, timer: 1500, showConfirmButton: false });
            }
        }).catch(function() {
            window.location.href = '/login';
        });
    });
});

// Theme Toggle
function toggleTheme() {
    var body = document.body;
    var icon = document.getElementById('themeIcon');
    body.classList.toggle('dark-theme');
    if (body.classList.contains('dark-theme')) {
        icon.className = 'bi bi-sun-fill';
        localStorage.setItem('theme', 'dark');
    } else {
        icon.className = 'bi bi-moon-fill';
        localStorage.setItem('theme', 'light');
    }
}

// Load saved theme
if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-theme');
    var icon = document.getElementById('themeIcon');
    if (icon) icon.className = 'bi bi-sun-fill';
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
        var target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});