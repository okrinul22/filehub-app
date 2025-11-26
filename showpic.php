<?php
session_start();
include('dbconnect.php');

// Check if user is logged in
if (!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Get user data using prepared statement (more secure)
$query = "SELECT username, namefile, typefile, size FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Files - FileHub</title>

    <!-- Bootstrap 4 CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">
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
                    <li class="nav-item">
                        <a class="nav-link" href="input.php">
                            <i class="fas fa-upload mr-1"></i>Upload
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-user mr-1"></i><?php echo htmlspecialchars($username); ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center text-white">
                    <h1 class="display-4 font-weight-bold mb-3">
                        <i class="fas fa-images mr-3"></i>My Files
                    </h1>
                    <p class="lead mb-4">
                        Welcome back, <?php echo htmlspecialchars($username); ?>! Here are your uploaded files.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="input.php" class="btn btn-light btn-lg">
                            <i class="fas fa-upload mr-2"></i>Upload New File
                        </a>
                        <a href="index.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-home mr-2"></i>Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Files Section -->
    <section class="py-5">
        <div class="container">
            <?php if($row && !empty($row['namefile'])): ?>
            <div class="row">
                <div class="col-12">
                    <h2 class="text-center mb-4 text-gray-800">
                        <i class="fas fa-file mr-2"></i>Your Uploaded Files
                    </h2>
                </div>
            </div>

            <div class="image-grid">
                <!-- File Card -->
                <div class="image-card">
                    <?php
                    // Check if it's an image file
                    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                    $file_extension = strtolower(pathinfo($row['namefile'], PATHINFO_EXTENSION));
                    $is_image = in_array($file_extension, $image_extensions);
                    ?>

                    <?php if($is_image && file_exists($row['namefile'])): ?>
                    <img src="<?php echo htmlspecialchars($row['namefile']); ?>"
                         alt="Uploaded file"
                         class="card-img-top"
                         onerror="this.src='https://via.placeholder.com/300x200/667eea/ffffff?text=Image+Not+Found'">
                    <?php else: ?>
                    <div class="text-center p-5 bg-light">
                        <i class="fas fa-file fa-3x text-purple-600 mb-3"></i>
                        <p class="text-muted mb-0">
                            <?php echo htmlspecialchars(pathinfo($row['namefile'], PATHINFO_EXTENSION)); ?> File
                        </p>
                    </div>
                    <?php endif; ?>

                    <div class="image-info">
                        <h5 class="image-title">
                            <?php echo htmlspecialchars(pathinfo($row['namefile'], PATHINFO_BASENAME)); ?>
                        </h5>

                        <div class="image-meta">
                            <p class="mb-1">
                                <i class="fas fa-file mr-2"></i>
                                Type: <?php echo htmlspecialchars($row['typefile']); ?>
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-database mr-2"></i>
                                Size: <?php echo number_format($row['size'] / 1024, 2); ?> KB
                            </p>
                        </div>

                        <div class="image-actions">
                            <a href="<?php echo htmlspecialchars($row['namefile']); ?>"
                               download
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>

                            <?php if(file_exists($row['namefile'])): ?>
                            <a href="<?php echo htmlspecialchars($row['namefile']); ?>"
                               target="_blank"
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye mr-1"></i>View
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php else: ?>
            <!-- No Files Message -->
            <div class="row">
                <div class="col-12">
                    <div class="card text-center p-5">
                        <i class="fas fa-folder-open fa-4x text-gray-400 mb-3"></i>
                        <h3 class="text-gray-700 mb-3">No Files Yet</h3>
                        <p class="text-gray-600 mb-4">
                            You haven't uploaded any files yet. Start by uploading your first file!
                        </p>
                        <a href="input.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-upload mr-2"></i>Upload Your First File
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-cloud-upload-alt mr-2"></i>FileHub</h5>
                    <p class="text-muted">Your secure file management solution</p>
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

    <!-- Custom JavaScript -->
    <script>
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add hover effects to cards
        document.querySelectorAll('.image-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>