<?php
// Debug script to check database connection and table structure
include('dbconnect.php');

echo "<h2>Database Debug Information</h2>";

// Check database connection
if ($conn) {
    echo "<p style='color: green;'>✅ Database connection: SUCCESS</p>";
} else {
    echo "<p style='color: red;'>❌ Database connection: FAILED</p>";
    echo "<p>Error: " . mysqli_connect_error() . "</p>";
    exit();
}

// Check if database exists
$db_check = mysqli_select_db($conn, $dbname);
if ($db_check) {
    echo "<p style='color: green;'>✅ Database 'users' exists</p>";
} else {
    echo "<p style='color: red;'>❌ Database 'users' does not exist</p>";

    // Try to create database
    $create_db = "CREATE DATABASE IF NOT EXISTS users";
    if (mysqli_query($conn, $create_db)) {
        echo "<p style='color: orange;'>⚠️ Created database 'users'</p>";
        mysqli_select_db($conn, $dbname);
    } else {
        echo "<p style='color: red;'>❌ Failed to create database: " . mysqli_error($conn) . "</p>";
    }
}

// Check if users table exists
$table_check = "SHOW TABLES LIKE 'users'";
$result = mysqli_query($conn, $table_check);

if (mysqli_num_rows($result) > 0) {
    echo "<p style='color: green;'>✅ Table 'users' exists</p>";

    // Show table structure
    echo "<h3>Table Structure:</h3>";
    $describe = mysqli_query($conn, "DESCRIBE users");
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = mysqli_fetch_assoc($describe)) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Show existing users
    echo "<h3>Existing Users:</h3>";
    $users = mysqli_query($conn, "SELECT username, pass FROM users");
    if (mysqli_num_rows($users) > 0) {
        echo "<table border='1'>";
        echo "<tr><th>Username</th><th>Password (first 20 chars)</th></tr>";
        while ($row = mysqli_fetch_assoc($users)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
            echo "<td>" . htmlspecialchars(substr($row['pass'], 0, 20)) . "...</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found in database</p>";
    }

} else {
    echo "<p style='color: red;'>❌ Table 'users' does not exist</p>";

    // Create table
    $create_table = "
    CREATE TABLE users (
        username VARCHAR(100) NOT NULL PRIMARY KEY,
        pass VARCHAR(255) NOT NULL,
        namefile VARCHAR(200) NOT NULL,
        typefile VARCHAR(200) NOT NULL,
        size VARCHAR(200) NOT NULL,
        picture LONGBLOB NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    if (mysqli_query($conn, $create_table)) {
        echo "<p style='color: green;'>✅ Created table 'users'</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create table: " . mysqli_error($conn) . "</p>";
    }
}

// Test file upload directory
echo "<h3>File Upload Directory Check:</h3>";
if (is_dir('images')) {
    echo "<p style='color: green;'>✅ 'images' directory exists</p>";
    if (is_writable('images')) {
        echo "<p style='color: green;'>✅ 'images' directory is writable</p>";
    } else {
        echo "<p style='color: red;'>❌ 'images' directory is not writable</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ 'images' directory does not exist</p>";
    if (mkdir('images', 0755, true)) {
        echo "<p style='color: green;'>✅ Created 'images' directory</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create 'images' directory</p>";
    }
}

echo "<h2>PHP Information:</h2>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";
echo "<p>Upload Max Filesize: " . ini_get('upload_max_filesize') . "</p>";
echo "<p>Post Max Size: " . ini_get('post_max_size') . "</p>";
echo "<p>Max Execution Time: " . ini_get('max_execution_time') . "s</p>";

mysqli_close($conn);
?>