<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: ../html/register.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "artspace_db");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$username = $_POST['username'];

$sql = "UPDATE users SET first_name=?, last_name=?, email=?, username=? WHERE id=?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
  die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("ssssi", $first_name, $last_name, $email, $username, $user_id);

if ($stmt->execute()) {
  echo "<script>alert('Profile updated successfully!'); window.location.href='../html/profile.php';</script>";
} else {
  echo "Error updating profile: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
