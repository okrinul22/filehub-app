# FileHub - Simple File Upload System

A PHP web application where users can register accounts and upload files.

## What It Does

- **User Registration**: Create an account with username and password
- **File Upload**: Upload any file (max 10MB) when registering
- **Login**: Sign in to view your uploaded files
- **File Gallery**: See all files you've uploaded

## How to Use

### For New Users
1. Open the website
2. Click "Register"
3. Enter username and password
4. Choose a file to upload
5. Click "Register & Upload"

### For Existing Users
1. Click "Login"
2. Enter your username and password
3. Click "My Files" to see your uploads

## What You Need

- PHP server (like Laragon, XAMPP)
- MySQL database
- Create database named `users`

## Quick Setup

1. Import `sql/users.sql` into your database
2. Make sure `images/` folder exists and can be written to
3. Update database settings in `dbconnect.php` if needed

## Main Files

- `index.php` - Homepage
- `input.php` - Registration form
- `login.php` - Login form
- `process.php` - Handles registration and file upload
- `pictureshow.php` - Shows user's files
- `dbconnect.php` - Database connection

## Important Notes

- Max file size: 10MB
- Files saved in `images/` folder
- Passwords are encrypted for security
- Works on mobile phones too