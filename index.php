<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mero Gold - Gold Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <i class="fas fa-gem"></i>
                <h1>Mero Gold</h1>
            </div>
            <nav class="navbar">
                <button class="login-btn" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </nav>
        </header>

        <!-- Main Content -->
        <main style="padding: 60px 0;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center;">
                <div>
                    <h2 style="font-size: 2.5rem; color: #333; margin-bottom: 20px;">Welcome to Mero Gold</h2>
                    <p style="font-size: 1.2rem; color: #666; margin-bottom: 30px; line-height: 1.8;">
                        Calculate gold value instantly, track market rates, and manage your gold investments. 
                        Simple, accurate, and secure gold management system.
                    </p>
                    <div style="display: flex; gap: 20px;">
                        <a href="customer/signup.php" style="background-color: #FFD700; color: #333; text-decoration: none; padding: 15px 30px; border-radius: 5px; font-weight: 600; display: inline-flex; align-items: center; gap: 10px;">
                            <i class="fas fa-user-plus"></i> Create Account
                        </a>
                       
                    </div>
                </div>
                <div style="text-align: center;">
                    <i class="fas fa-gem" style="font-size: 12rem; color: #FFD700; opacity: 0.8;"></i>
                </div>
            </div>
        </main>

        <!-- Login Modal -->
        <div class="modal" id="loginModal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2 style="margin-bottom: 20px;">Login Options</h2>
                <div class="login-options">
                    <a href="admin/login.php" class="login-option">
                        <i class="fas fa-user-shield"></i>
                        <h3>Admin Login</h3>
                        <p>Admin dashboard</p>
                    </a>
                    <a href="customer/login.php" class="login-option">
                        <i class="fas fa-user"></i>
                        <h3>Customer Login</h3>
                        <p>Customer dashboard</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Login Modal
        document.addEventListener('DOMContentLoaded', function() {
            const loginBtn = document.getElementById('loginBtn');
            const loginBtn2 = document.getElementById('loginBtn2');
            const loginModal = document.getElementById('loginModal');
            const closeBtn = document.querySelector('.close');
            
            function openModal() {
                loginModal.style.display = 'block';
            }
            
            if (loginBtn) loginBtn.addEventListener('click', openModal);
            if (loginBtn2) loginBtn2.addEventListener('click', openModal);
            
            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    loginModal.style.display = 'none';
                });
            }
            
            window.addEventListener('click', function(event) {
                if (event.target === loginModal) {
                    loginModal.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>