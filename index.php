<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload System - Home</title>

    <!-- Bootstrap 4 CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-md sticky-top">
        <div class="container">
            <a class="navbar-brand text-purple-600" href="index.php">
                <i class="fas fa-cloud-upload-alt mr-2"></i>FileHub
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home mr-1"></i>Home
                        </a>
                    </li>

                    <?php if(isset($_SESSION['username']) && !empty($_SESSION['username'])): ?>
                        <li class="nav-item">
                            <a class="nav-link text-gray-700 hover:text-purple-600" href="pictureshow.php">
                                <i class="fas fa-images mr-1"></i>My Files
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-gray-700 hover:text-purple-600" href="input.php">
                                <i class="fas fa-upload mr-1"></i>Upload
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-gray-700 hover:text-purple-600" href="#" id="navbarDropdown" role="button" data-toggle="dropdown">
                                <i class="fas fa-user mr-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </a>
                            </div>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">
                                <i class="fas fa-sign-in-alt mr-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="input.php">
                                <i class="fas fa-user-plus mr-1"></i>Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient text-white py-5">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <h1 class="display-4 font-weight-bold mb-4">
                        Welcome to FileHub
                    </h1>
                    <p class="lead mb-4">
                        Your secure and simple file upload solution. Upload, manage, and share your files with ease.
                    </p>

                    <?php if(isset($_SESSION['username']) && !empty($_SESSION['username'])): ?>
                        <div class="d-flex gap-3">
                            <a href="pictureshow.php" class="btn btn-light btn-lg px-4 py-2">
                                <i class="fas fa-images mr-2"></i>View My Files
                            </a>
                            <a href="input.php" class="btn btn-outline-light btn-lg px-4 py-2">
                                <i class="fas fa-upload mr-2"></i>Upload New File
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="login.php" class="btn btn-light btn-lg px-4 py-3">
                                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                            </a>
                            <a href="input.php" class="btn btn-outline-light btn-lg px-4 py-3">
                                <i class="fas fa-user-plus mr-2"></i>Register
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 15rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-4 text-gray-800">Features</h2>
                    <p class="lead text-gray-600">Everything you need for file management</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-shield-alt fa-3x text-purple-600 mb-3"></i>
                            <h5 class="card-title">Secure Upload</h5>
                            <p class="card-text text-muted">Your files are protected with secure authentication and upload processes.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-folder-open fa-3x text-purple-600 mb-3"></i>
                            <h5 class="card-title">Easy Management</h5>
                            <p class="card-text text-muted">Organize and manage your files with our intuitive interface.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-share-alt fa-3x text-purple-600 mb-3"></i>
                            <h5 class="card-title">Quick Access</h5>
                            <p class="card-text text-muted">Access your files anytime, anywhere with our user-friendly system.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="display-4 text-gray-800 mb-4">Get Started Today</h2>
                    <p class="lead text-gray-600 mb-4">Join thousands of users who trust FileHub for their file management needs</p>

                    <?php if(isset($_SESSION['username']) && !empty($_SESSION['username'])): ?>
                        <a href="input.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-upload mr-2"></i>Upload Your First File
                        </a>
                    <?php else: ?>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="login.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                            </a>
                            <a href="input.php" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-user-plus mr-2"></i>Register
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-cloud-upload-alt mr-2"></i>FileHub</h5>
                    <p class="text-muted">Simple, secure file management solution</p>
                </div>
                <div class="col-md-6 text-md-right">
                    <p class="text-muted mb-0">
                        &copy; <?php echo date('Y'); ?> FileHub. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>