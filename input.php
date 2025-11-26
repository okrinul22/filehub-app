<?php
session_start();
include("dbconnect.php");

// Handle messages
$message = "";
$message_type = "";

if(isset($_GET['success']) && $_GET['success'] == 'registered') {
    $message = "Registration successful! You can now login.";
    $message_type = "success";
} elseif(isset($_GET['error'])) {
    switch($_GET['error']) {
        case 'db_connection_failed':
            $message = "Database connection failed. Please check your database configuration.";
            $message_type = "error";
            break;
        case 'database_error':
            $message = "Database error occurred. Please try again.";
            $message_type = "error";
            break;
        case 'username_exists':
            $message = "Username already exists. Please choose another.";
            $message_type = "error";
            break;
        case 'empty_fields':
            $message = "Please fill in all required fields.";
            $message_type = "error";
            break;
        case 'invalid_request':
            $message = "Invalid request. Please try again.";
            $message_type = "error";
            break;
        case 'file_too_large':
            $message = "File is too large. Maximum size is 10MB.";
            $message_type = "error";
            break;
        case 'file_partial':
            $message = "File was only partially uploaded. Please try again.";
            $message_type = "error";
            break;
        case 'file_move_failed':
            $message = "Failed to save file. Please check folder permissions.";
            $message_type = "error";
            break;
        case 'directory_creation_failed':
            $message = "Failed to create upload directory. Please check permissions.";
            $message_type = "error";
            break;
        case 'registration_failed':
            $message = "Registration failed. Please try again.";
            $message_type = "error";
            break;
        case 'file_upload_failed':
            $message = "File upload failed. Please try again.";
            $message_type = "error";
            break;
        case 'no_file_uploaded':
            $message = "Please select a file to upload.";
            $message_type = "error";
            break;
        default:
            $message = "An error occurred. Please try again.";
            $message_type = "error";
            break;
    }
}

if(isset($_SESSION['username'])){
    $login = "";
    $username = $_SESSION['username'];
} else {
    $username = "";
    $login = "<a href='login.php' class='btn btn-primary'>Login</a>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register & Upload - FileHub</title>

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
                    <?php if(!isset($_SESSION['username'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="login.php">
                            <i class="fas fa-sign-in-alt mr-1"></i>Login
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="pictureshow.php">
                            <i class="fas fa-images mr-1"></i>My Files
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="logout.php">
                            <i class="fas fa-sign-out-alt mr-1"></i>Logout
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Upload Container -->
    <div class="container py-5" style="min-height: 100vh;">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="upload-card p-5">
                    <!-- Logo and Brand -->
                    <div class="text-center mb-4">
                        <i class="fas fa-cloud-upload-alt brand-logo mb-3"></i>
                        <h2 class="font-weight-bold text-gray-800">
                            <?php echo isset($_SESSION['username']) ? 'Upload New File' : 'Register & Upload'; ?>
                        </h2>
                        <p class="text-muted">
                            <?php echo isset($_SESSION['username']) ? 'Add a new file to your collection' : 'Create an account and upload your first file'; ?>
                        </p>
                    </div>

                    <!-- Alert Messages -->
                    <?php if(!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?> alert-custom alert-dismissible fade show mb-4" role="alert">
                        <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-triangle'; ?> mr-2"></i>
                        <?php echo $message; ?>
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <!-- Upload Form -->
                    <form action="process.php" method="POST" enctype="multipart/form-data">
                        <?php if(!isset($_SESSION['username'])): ?>
                        <!-- Username Field -->
                        <div class="form-group mb-3">
                            <label for="username" class="text-gray-700 font-weight-semibold">
                                <i class="fas fa-user mr-2"></i>Username
                            </label>
                            <input type="text"
                                   class="form-control"
                                   name="username"
                                   id="username"
                                   value="<?php echo $username; ?>"
                                   placeholder="Choose a username"
                                   required>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group mb-4">
                            <label for="password" class="text-gray-700 font-weight-semibold">
                                <i class="fas fa-lock mr-2"></i>Password
                            </label>
                            <input type="password"
                                   class="form-control"
                                   name="password"
                                   id="password"
                                   placeholder="Choose a strong password"
                                   required>
                        </div>
                        <?php endif; ?>

                        <!-- File Upload Field -->
                        <div class="form-group mb-4">
                            <label class="text-gray-700 font-weight-semibold">
                                <i class="fas fa-file mr-2"></i>Select File
                            </label>
                            <div class="file-input-wrapper">
                                <input type="file" name="userfile" id="userfile" required>
                                <label for="userfile" class="file-input-label">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-purple-600 mb-2"></i>
                                    <p class="text-gray-600 mb-0">Click to choose file or drag and drop</p>
                                    <small class="text-muted">Supported: Images, documents, videos</small>
                                </label>
                            </div>
                            <small id="file-name" class="text-success mt-2 d-block"></small>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-upload btn-block text-white">
                                <i class="fas fa-upload mr-2"></i>
                                <?php echo isset($_SESSION['username']) ? 'Upload File' : 'Register & Upload'; ?>
                            </button>
                        </div>

                        <!-- Additional Links -->
                        <div class="text-center">
                            <a href="showpic.php" class="btn btn-outline-secondary mr-2">
                                <i class="fas fa-images mr-1"></i>View Files
                            </a>
                            <a href="index.php" class="btn btn-outline-primary">
                                <i class="fas fa-home mr-1"></i>Home
                            </a>
                        </div>
                    </form>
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
        // File input handling
        document.getElementById('userfile').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || '';
            const fileLabel = document.querySelector('.file-input-label');
            const fileNameDisplay = document.getElementById('file-name');

            if(fileName) {
                fileLabel.innerHTML = `
                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                    <p class="text-success mb-0">${fileName}</p>
                    <small class="text-muted">Click to change file</small>
                `;
                fileNameDisplay.textContent = `Selected: ${fileName}`;
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            const file = document.getElementById('userfile');

            if(username && !username.value.trim()) {
                e.preventDefault();
                alert('Please enter a username');
                username.focus();
                return false;
            }

            if(password && !password.value.trim()) {
                e.preventDefault();
                alert('Please enter a password');
                password.focus();
                return false;
            }

            if(!file.files[0]) {
                e.preventDefault();
                alert('Please select a file to upload');
                file.focus();
                return false;
            }
        });
    </script>
</body>
</html>