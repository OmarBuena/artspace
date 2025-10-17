<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  // Redirect to login or register if user not logged in
  header("Location: ../html/register.php");
  exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "artspace_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch only the fields that exist
$sql = "SELECT first_name, last_name, email, username FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
  die("SQL prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>
