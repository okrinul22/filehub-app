<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('dbconnect.php');

// Check database connection first
if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    header('location:input.php?error=db_connection_failed');
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location:input.php?error=invalid_request');
    exit();
}

// Sanitize and validate inputs
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    header('location:input.php?error=empty_fields');
    exit();
}

// Check if username already exists
$check_query = "SELECT username FROM users WHERE username = ?";
$check_stmt = mysqli_prepare($conn, $check_query);

if (!$check_stmt) {
    error_log("Prepare statement failed: " . mysqli_error($conn));
    header('location:input.php?error=database_error');
    exit();
}

mysqli_stmt_bind_param($check_stmt, "s", $username);
mysqli_stmt_execute($check_stmt);
$result = mysqli_stmt_get_result($check_stmt);

if(mysqli_num_rows($result) > 0) {
    mysqli_stmt_close($check_stmt);
    header('location:input.php?error=username_exists');
    exit();
}
mysqli_stmt_close($check_stmt);

// Handle file upload
if(!isset($_FILES['userfile']) || $_FILES['userfile']['error'] !== UPLOAD_ERR_OK) {
    $file_error = $_FILES['userfile']['error'] ?? 'unknown';
    error_log("File upload error: " . $file_error);

    // Provide specific error messages
    switch($file_error) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            header('location:input.php?error=file_too_large');
            break;
        case UPLOAD_ERR_PARTIAL:
            header('location:input.php?error=file_partial');
            break;
        case UPLOAD_ERR_NO_FILE:
            header('location:input.php?error=no_file_uploaded');
            break;
        default:
            header('location:input.php?error=file_upload_failed');
    }
    exit();
}

$fileName = basename($_FILES['userfile']['name']);
$fileSize = $_FILES['userfile']['size'];
$fileTemp = $_FILES['userfile']['tmp_name'];
$fileType = $_FILES['userfile']['type'];

// Validate file size (max 10MB)
if ($fileSize > 10 * 1024 * 1024) {
    header('location:input.php?error=file_too_large');
    exit();
}

// Create images directory if it doesn't exist
if (!is_dir('images')) {
    if (!mkdir('images', 0755, true)) {
        error_log("Failed to create images directory");
        header('location:input.php?error=directory_creation_failed');
        exit();
    }
}

// Create safe filename
$fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
$baseName = pathinfo($fileName, PATHINFO_FILENAME);
$safeBaseName = preg_replace("/[^A-Za-z0-9_\-]/", "_", $baseName);
$safeFileName = $safeBaseName . '_' . time() . '.' . $fileExtension;
$location = "images/" . $safeFileName;

// Move uploaded file
if(!move_uploaded_file($fileTemp, $location)) {
    error_log("Failed to move uploaded file from $fileTemp to $location");
    header('location:input.php?error=file_move_failed');
    exit();
}

// Hash password for security
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Use prepared statement to prevent SQL injection
$query = "INSERT INTO users (username, pass, namefile, typefile, size, picture) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    error_log("Prepare statement failed: " . mysqli_error($conn));
    header('location:input.php?error=database_error');
    exit();
}

// For now, we'll store empty binary data to avoid issues
$photouser = '';

mysqli_stmt_bind_param($stmt, "ssssis",
    $username,
    $hashed_password,
    $location,
    $fileType,
    $fileSize,
    $photouser
);

if(mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    error_log("User registered successfully: $username");
    header('location:input.php?success=registered');
} else {
    $error = mysqli_stmt_error($stmt);
    error_log("Registration failed: " . $error);
    mysqli_stmt_close($stmt);

    // Clean up uploaded file on registration failure
    if (file_exists($location)) {
        unlink($location);
    }

    header('location:input.php?error=registration_failed');
}
?>