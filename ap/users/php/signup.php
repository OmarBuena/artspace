<?php
// signup.php

// Start session to store user data
session_start();

// 1. Connect to MySQL
$servername = "localhost";
$username = "root"; // default for XAMPP
$password = ""; // default empty
$dbname = "artspace_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// 2. Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $first_name = trim($_POST['firstName']);
  $last_name = trim($_POST['lastName']);
  $email = trim($_POST['email']);
  $username = trim($_POST['username']);
  $password = $_POST['password'];

  // 3. Validate required fields
  if (empty($first_name) || empty($last_name) || empty($email) || empty($username) || empty($password)) {
    die("All fields are required.");
  }

  // 4. Check if email or username already exists
  $checkQuery = "SELECT * FROM users WHERE email = ? OR username = ?";
  $stmt = $conn->prepare($checkQuery);
  $stmt->bind_param("ss", $email, $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    echo "<script>alert('Email or Username already exists.'); window.location.href='../html/register.php';</script>";
    exit();
  }

  // 5. Hash the password securely
  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

  // 6. Insert into database
  $insertQuery = "INSERT INTO users (first_name, last_name, email, username, password) VALUES (?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($insertQuery);
  $stmt->bind_param("sssss", $first_name, $last_name, $email, $username, $hashedPassword);

  if ($stmt->execute()) {
    // 7. Store user info in session
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;

    // Redirect to dashboard
    echo "<script>alert('Account created successfully!'); window.location.href='../html/dashboard.php';</script>";
    exit();
  } else {
    echo "Error: " . $conn->error;
  }

  $stmt->close();
}

$conn->close();
?>
