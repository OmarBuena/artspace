<?php
// login.php
$servername = "localhost";
$username = "root"; // default in XAMPP
$password = ""; // default is empty
$dbname = "artspace_db";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$email = trim($_POST['loginEmail']);
$password = trim($_POST['loginPassword']);

// Find user by email
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists
if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();

  // Verify password
  if (password_verify($password, $user['password'])) {
    // Start session
    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    // Redirect to dashboard or home
    header("Location: ../html/dashboard.php");
    exit();
  } else {
    echo "<script>alert('Incorrect password.'); window.history.back();</script>";
  }
} else {
  echo "<script>alert('No account found with that email.'); window.history.back();</script>";
}

$conn->close();
?>
