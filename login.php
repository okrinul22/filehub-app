<?php
session_start();
if(isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FileHub</title>

    <!-- Bootstrap 4 CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="login-container">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent position-absolute w-100">
        <div class="container">
            <a class="navbar-brand text-white font-weight-bold" href="index.php">
                <i class="fas fa-cloud-upload-alt mr-2"></i>FileHub
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php">
                            <i class="fas fa-home mr-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="input.php">
                            <i class="fas fa-user-plus mr-1"></i>Register
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Floating Shapes Background -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Login Container -->
    <div class="login-container d-flex align-items-center justify-content-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="login-card p-5">
                        <!-- Logo and Brand -->
                        <div class="text-center mb-4">
                            <i class="fas fa-cloud-upload-alt brand-logo mb-3"></i>
                            <h2 class="font-weight-bold text-gray-800">Welcome Back</h2>
                            <p class="text-muted">Sign in to access your files</p>
                        </div>

                        <!-- Login Form -->
                        <form method="POST" name="login" action="loginprocess.php?mod=login">
                            <!-- Username Field -->
                            <div class="form-group mb-4">
                                <label for="username" class="text-gray-700 font-weight-semibold mb-2">
                                    <i class="fas fa-user mr-2"></i>Username
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                    </div>
                                    <input type="text"
                                           class="form-control"
                                           name="username"
                                           id="username"
                                           placeholder="Enter your username"
                                           required>
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div class="form-group mb-4">
                                <label for="password" class="text-gray-700 font-weight-semibold mb-2">
                                    <i class="fas fa-lock mr-2"></i>Password
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                    </div>
                                    <input type="password"
                                           class="form-control"
                                           name="password"
                                           id="password"
                                           placeholder="Enter your password"
                                           required>
                                </div>
                            </div>

                            <!-- Remember Me Checkbox -->
                            <div class="form-group mb-4">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="rememberMe">
                                    <label class="custom-control-label text-gray-600" for="rememberMe">
                                        Remember me
                                    </label>
                                </div>
                            </div>

                            <!-- Login Button -->
                            <div class="form-group mb-4">
                                <button type="submit" name="login" class="btn btn-login btn-block text-white">
                                    <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                                </button>
                            </div>

                            <!-- Links -->
                            <div class="text-center">
                                <p class="text-muted mb-2">
                                    Don't have an account?
                                    <a href="input.php" class="text-purple-600 font-weight-semibold">
                                        Create Account
                                    </a>
                                </p>
                                <a href="index.php" class="text-gray-600">
                                    <i class="fas fa-arrow-left mr-1"></i>Back to Home
                                </a>
                            </div>
                        </form>

                        <!-- Security Notice -->
                        <div class="mt-4 p-3 bg-light rounded-lg">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt mr-1"></i>
                                Your login information is secure and encrypted
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        // Add form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!username || !password) {
                e.preventDefault();
                alert('Please enter both username and password');
                return false;
            }
        });

        // Add input animations
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.classList.add('shadow-sm');
            });
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.classList.remove('shadow-sm');
            });
        });
    </script>
</body>
</html>